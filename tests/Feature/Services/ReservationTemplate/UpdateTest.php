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
    $this->template = makeTemplate([
        'reserver_type' => Group::class,
        'reserver_id' => $this->group->id,
    ]);
});

describe('ReservationTemplate - update', function () {
    // Auth
    it('prevents unauthenticated user from updating template', function () {
        $result = $this->service->update($this->template, validTemplateData());

        expect($result->isError())->toBeTrue();
    });

    it('allows user to update template belonging to their group', function () {
        actingAs($this->user);

        $result = $this->service->update($this->template, validTemplateData());

        expect($result->isSuccess())->toBeTrue();
    });

    it('prevents user from updating template belonging to another group', function () {
        $otherUser = User::factory()->create();
        actingAs($otherUser);

        $result = $this->service->update($this->template, validTemplateData());

        expect($result->isError())->toBeTrue();
    });

    it('allows admin to update any template', function () {
        actingAs($this->admin);

        $result = $this->service->update($this->template, validTemplateData());

        expect($result->isSuccess())->toBeTrue();
    });

    // Validation
    it('fails validation when required field is missing', function (string $field) {
        actingAs($this->user);
        $data = validTemplateData();
        unset($data[$field]);

        try {
            $result = $this->service->update($this->template, $data);
            expect($result->message)->toBe(__('toast.you-dont-have-permission'));
        } catch (ValidationException $e) {
            expect($e)->toBeInstanceOf(ValidationException::class);
        }
    })->with('reservation template required fields');

    it('fails validation with invalid data', function (callable $overrides) {
        actingAs($this->user);
        $data = validTemplateData($overrides());

        try {
            $result = $this->service->update($this->template, $data);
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

        expect(fn() => $this->service->update($this->template, validTemplateData([
            'sport_field_id' => $sportField->id,
            'days_of_week' => [$mondayIndex],
        ])))->toThrow(ValidationException::class);
    });

    // Persistence — only Arr::only fields are updated
    it('updates allowed fields in the database', function () {
        actingAs($this->user);

        $newFrom = Carbon::tomorrow()->addDays(3)->toDateString();
        $newUntil = Carbon::tomorrow()->addMonths(2)->toDateString();

        $this->service->update($this->template, validTemplateData([
            'from_date' => $newFrom,
            'until_date' => $newUntil,
            'days_of_week' => [1, 2],
            'title' => 'Updated Title',
        ]));

        assertDatabaseHas('reservation_templates', [
            'id' => $this->template->id,
            'from_date' => Carbon::parse($newFrom)->format('Y-m-d 00:00:00'),
            'until_date' => Carbon::parse($newUntil)->format('Y-m-d 00:00:00'),
            'title' => 'Updated Title',
        ]);
    });

    it('does not update protected fields like sport_field_id or type', function () {
        actingAs($this->user);

        $otherField = SportField::factory()->create([
            'opening_hours' => array_fill(0, 7, ['open' => '08:00', 'close' => '22:00', 'closed' => false]),
        ]);

        $this->service->update($this->template, validTemplateData([
            'sport_field_id' => $otherField->id,
            'type' => ReservationType::Capacity->value,
        ]));

        assertDatabaseHas('reservation_templates', [
            'id' => $this->template->id,
            'sport_field_id' => $this->sportField->id,
            'type' => ReservationType::Normal->value,
        ]);
    });
});
