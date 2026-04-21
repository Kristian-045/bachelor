<?php

use App\Data\ReservationType;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = makeStandardSportField();
    $this->start = Carbon::tomorrow()->setTime(10, 0);
    $this->end = $this->start->copy()->addMinutes(90);
    $this->user = $this->userWithPermissions(['manage_reservation_group', 'manage_capacity_reservation_group']);
    $this->group = $this->user->groups()->sole();
    $this->reservation = Reservation::factory()->create([
        'sport_field_id' => $this->sportField->id,
        'reserver_id' => $this->group->id,
        'reserver_type' => Group::class,
        'type' => ReservationType::Capacity,
        'start_time' => $this->start,
        'end_time' => $this->end,
    ]);
    $this->capacityReservation = CapacityReservation::factory()
        ->forReservation($this->reservation)->create([
            'max_people' => 10,
            'title' => 'Original Title',
            'cost' => 5.00,
        ]);

    setDayLimit(30);
});

function validCapacityUpdateData(array $overrides = []): array
{
    $newStart = test()->start->copy()->addDays(2)->setTime(10, 0);
    $newEnd = $newStart->copy()->addMinutes(90);

    return validReservationData(array_merge([
        'date' => $newStart->toDateString(),
        'start_time' => $newStart->format('H:i'),
        'end_time' => $newEnd->format('H:i'),
        'type' => ReservationType::Capacity->value,
        'reserver_id' => test()->group->id,
        'reserver_type' => Group::class,
        'type_data' => [
            'max_people' => 10,
            'title' => 'Updated Title',
            'cost' => 8.00,
        ],
    ], $overrides));
}

describe('CapacityReservation - update', function () {
    // Auth & Permission
    it('denies user without capacity permission from updating', function () {
        $userWithoutPermission = User::factory()->create();
        actingAs($userWithoutPermission);

        $result = $this->service->update($this->reservation, validCapacityUpdateData());

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    });

    it('allows user with capacity permission to update capacity reservation', function () {
        actingAs($this->user);

        $result = $this->service->update($this->reservation, validCapacityUpdateData());

        expect($result->isSuccess())->toBeTrue();
    });

    // Validation
    it('validates type_data fields on update', function (array $typeData, ?string $expectedErrorField) {
        actingAs($this->user);
        $data = validCapacityUpdateData(['type_data' => $typeData]);

        if ($expectedErrorField) {
            try {
                $this->service->update($this->reservation, $data);
                $this->fail('ValidationException was not thrown for field: ' . $expectedErrorField);
            } catch (ValidationException $e) {
                expect($e->errors())->toHaveKey('type_data.' . $expectedErrorField);
            }
        } else {
            $result = $this->service->update($this->reservation, $data);
            expect($result->isSuccess())->toBeTrue();
        }
    })->with([
        [['title' => 'Test', 'cost' => 5.00], 'max_people'],
        [['max_people' => 0], 'max_people'],
        [['max_people' => 10, 'title' => null, 'cost' => 1], null],
    ]);

    // Persistence
    it('updates reservation and capacity child correctly', function () {
        actingAs($this->user);

        $typeData = ['max_people' => 20, 'title' => 'New Title', 'cost' => 15.00];
        $result = $this->service->update($this->reservation, validCapacityUpdateData([
            'type_data' => $typeData,
        ]));

        assertDatabaseHas('reservations', [
            'id' => $this->reservation->id,
            'type' => ReservationType::Capacity->value,
        ]);

        assertDatabaseHas('capacity_reservations', [
            'reservation_id' => $this->reservation->id,
            'max_people' => $typeData['max_people'],
            'title' => $typeData['title'],
            'cost' => $typeData['cost'],
        ]);

        expect($result->data->capacity)->toBeInstanceOf(CapacityReservation::class)
            ->and($result->data->capacity->max_people)->toBe($typeData['max_people']);
    });

    // Type switching
    it('deletes capacity extension when switching to Normal type', function () {
        actingAs($this->user);

        $this->service->update($this->reservation, validReservationData([
            'type' => ReservationType::Normal->value,
            'reserver_id' => $this->group->id,
            'reserver_type' => Group::class,
        ]));

        assertDatabaseMissing('capacity_reservations', [
            'reservation_id' => $this->reservation->id,
        ]);

        assertDatabaseHas('reservations', [
            'id' => $this->reservation->id,
            'type' => ReservationType::Normal->value,
        ]);
    });

    it('replaces capacity extension when switching to Unavailability type', function () {
        $adminUser = $this->userWithPermissions([
            'manage_reservation_global',
            'manage_capacity_reservation_global',
            'manage_unavailability_global',
        ]);
        $group = $adminUser->groups()->sole();
        actingAs($adminUser);

        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
            'type' => ReservationType::Capacity,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);
        CapacityReservation::factory()->forReservation($reservation)->create();

        $this->service->update($reservation, validReservationData([
            'date' => $this->start->copy()->addDays(3)->toDateString(),
            'start_time' => $this->start->format('H:i'),
            'end_time' => $this->end->format('H:i'),
            'type' => ReservationType::Unavailability->value,
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
            'type_data' => [
                'reason' => 'test'
            ]
        ]));

        assertDatabaseMissing('capacity_reservations', ['reservation_id' => $reservation->id]);
        assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'type' => ReservationType::Unavailability->value,
        ]);
        assertDatabaseHas('unavailabilities', [
            'reservation_id' => $reservation->id,
            'reason' => 'test'
        ]);
    });
});
