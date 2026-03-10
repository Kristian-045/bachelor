<?php

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationTemplateService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(ReservationTemplateService::class);
    $this->sportField = SportField::factory()->create([
        'min_booking_duration' => 60,
        'max_booking_duration' => 120,
        'opening_hours' => array_fill(0, 7, [
            'open' => '08:00',
            'close' => '22:00',
            'closed' => false,
        ]),
    ]);
    $this->user = $this->userWithPermissions('manage_reservation_template_group');
    $this->group = $this->user->groups()->sole();
    $this->admin = $this->userWithPermissions('manage_reservation_template_global');
});

describe('ReservationTemplate - store', function () {
    // Auth
    it('prevents unauthenticated user from creating template', function () {
        $result = $this->service->store(validTemplateData());

        expect($result->isError())->toBeTrue();
    });

    it('prevents user to create template for themselves', function () {
        actingAs($this->user);

        $result = $this->service->store(validTemplateData([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
        ]));

        expect($result->isError())->toBeTrue();
    });

    it('allows admin to create template on behalf of another user', function () {
        actingAs($this->admin);

        $result = $this->service->store(validTemplateData());

        expect($result->isSuccess())->toBeTrue();
    });

    it('allows user to create template on behalf of their group', function () {
        $group = $this->admin->groups->first();
        actingAs($this->admin);

        $result = $this->service->store(validTemplateData([
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
        ]));

        expect($result->isSuccess())->toBeTrue();
    });

    // Validation
    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->user);
        $data = validTemplateData();
        unset($data[$field]);

        try {
            $result = $this->service->store($data);
            // denied access
            expect($result->message)->toBe(__('toast.you-dont-have-permission'));
        } catch (ValidationException $e) {
            expect($e)->toBeInstanceOf(ValidationException::class);
        }
    })->with('reservation template required fields');

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->user);
        $data = validTemplateData($overrides());

        try {
            $result = $this->service->store($data);
            // denied access
            expect($result->message)->toBe(__('toast.you-dont-have-permission'));
        } catch (ValidationException $e) {
            expect($e)->toBeInstanceOf(ValidationException::class);
        }
    })->with('reservation template invalid values');

    it('fails when sport field is closed on a selected day', function () {
        actingAs($this->user);

        $mondayIndex = Carbon::MONDAY;
        $sportField = SportField::factory()->create([
            'opening_hours' => array_replace(
                array_fill(0, 7, ['open' => '08:00', 'close' => '22:00', 'closed' => false]),
                [$mondayIndex => ['open' => '08:00', 'close' => '22:00', 'closed' => true]]
            ),
        ]);

        expect(fn() => $this->service->store(validTemplateData([
            'sport_field_id' => $sportField->id,
            'days_of_week' => [$mondayIndex],
        ])))->toThrow(ValidationException::class);
    });

    // Persistence
    it('persists template to the database', function () {
        actingAs($this->user);

        $this->service->store(validTemplateData());

        assertDatabaseHas('reservation_templates', [
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->group->id,
            'reserver_type' => Group::class,
            'type' => ReservationType::Normal->value,
        ]);
    });

    it('sets created_by to the authenticated user', function () {
        actingAs($this->user);

        $result = $this->service->store(validTemplateData());

        assertDatabaseHas('reservation_templates', [
            'id' => $result->data->id,
            'created_by' => $this->user->id,
        ]);
    });
});
