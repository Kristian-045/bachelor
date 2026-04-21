<?php

use App\Data\ReservationType;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = makeStandardSportField();
    $this->start = Carbon::tomorrow()->setTime(10, 0);
    $this->end = $this->start->copy()->addMinutes(90);
    $this->user = $this->userWithPermissions(['manage_reservation_group', 'manage_capacity_reservation_group']);
    $this->group = $this->user->groups()->sole();
    $this->reservation_data = validCapacityReservationData([
        'reserver_id' => $this->group->id,
        'reserver_type' => Group::class
    ]);
    setDayLimit(30);
});

describe('CapacityReservation - store', function () {
    // --- Auth & Permission ---
    it('denies users without capacity permission', function () {
        $userWithoutPermission = User::factory()->create();
        actingAs($userWithoutPermission);

        $result = $this->service->store(validCapacityReservationData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows users with capacity permission to create capacity reservation', function () {
        actingAs($this->user);

        $result = $this->service->store($this->reservation_data);

        expect($result->isSuccess())->toBeTrue();
    });

    // --- Validation ---
    it('validates type_data fields', function (array $typeData, ?string $expectedErrorField) {
        actingAs($this->user);

        $this->reservation_data ['type_data'] = $typeData;

        if ($expectedErrorField) {
            try {
                $this->service->store($this->reservation_data);
                $this->fail('ValidationException was not thrown for field: ' . $expectedErrorField);
            } catch (ValidationException $e) {
                expect($e->errors())->toHaveKey('type_data.' . $expectedErrorField);
            }
        } else {
            $result = $this->service->store($this->reservation_data);
            expect($result->isSuccess())->toBeTrue();
        }
    })->with([
        [['title' => 'Test', 'cost' => 5.00], 'max_people'],    // missing max_people
        [['max_people' => 1], 'cost'],                          // missing cost
        [['max_people' => 0], 'max_people'],                    // zero max_people
        [['max_people' => 10, 'title' => null, 'cost' => 1], null], // valid optional fields
    ]);

    // --- Persistence & Relation ---
    it('creates reservation and capacity child correctly', function () {
        actingAs($this->user);

        $typeData = ['max_people' => 15, 'title' => 'My Event', 'cost' => 10.00];

        $this->reservation_data ['type_data'] = $typeData;
        $result = $this->service->store($this->reservation_data);

        $reservation = $result->data;
        $capacityReservation = $reservation->capacity;

        // Reservation exists
        assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'type' => ReservationType::Capacity->value,
            'sport_field_id' => $this->sportField->id,
        ]);

        // CapacityReservation exists
        assertDatabaseHas('capacity_reservations', [
            'id' => $capacityReservation->id,
            'reservation_id' => $reservation->id,
            'max_people' => $typeData['max_people'],
            'title' => $typeData['title'],
            'cost' => $typeData['cost'],
        ]);

        // Relation is properly set
        expect($reservation->capacity)->toBeInstanceOf(CapacityReservation::class)
            ->and($reservation->capacity->max_people)->toBe($typeData['max_people']);
    });
});
