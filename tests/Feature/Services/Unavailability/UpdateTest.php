<?php

use App\Data\ReservationType;
use App\Events\Reservation\ReservationUpdated;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\Unavailability;
use App\Models\User;
use App\Services\ReservationService;
use Carbon\Carbon;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = SportField::factory()->create([
        'min_booking_duration' => 60,
        'max_booking_duration' => 120,
        'opening_hours' => array_fill(0, 7, [
            'open' => '08:00',
            'close' => '22:00',
            'closed' => false,
        ]),
    ]);
    $this->start = Carbon::now()->addDay()->setTime(10, 0);
    $this->end = $this->start->copy()->addMinutes(90);
    $this->user = $this->userWithPermissions(['manage_reservation_group', 'manage_unavailability_global']);
    $this->group = $this->user->groups()->sole();
    $this->reservation = Reservation::factory()->create([
        'sport_field_id' => $this->sportField->id,
        'reserver_id' => $this->group->id,
        'reserver_type' => Group::class,
        'type' => ReservationType::Unavailability,
        'start_time' => $this->start,
        'end_time' => $this->end,
    ]);
    $this->unavailability = Unavailability::factory()->create([
        'reservation_id' => $this->reservation->id,
        'reason' => 'Original reason',
    ]);

    setDayLimit(30);
});

describe('UnavailabilityReservation - update', function () {
    // Auth & Permission
    it('denies user without unavailability permission from updating', function () {
        $userWithoutPermission = User::factory()->create();
        actingAs($userWithoutPermission);

        $result = $this->service->update($this->reservation, validUnavailabilityData([
            'date' => $this->start->copy()->addDays(2)->toDateString(),
            'start_time' => $this->start->copy()->addDays(2)->setTime(10, 0)->format('H:i'),
            'end_time' => $this->start->copy()->addDays(2)->setTime(11, 30)->format('H:i'),
        ]));

        expect($result->isError())->toBeTrue();
    });



    // Persistence
    it('updates unavailability extension correctly', function () {
        actingAs($this->user);

        $result = $this->service->update($this->reservation, validUnavailabilityData([
            'date' => $this->start->copy()->addDays(2)->toDateString(),
            'start_time' => $this->start->copy()->addDays(2)->setTime(10, 0)->format('H:i'),
            'end_time' => $this->start->copy()->addDays(2)->setTime(11, 30)->format('H:i'),
            'type_data' => ['reason' => 'New reason'],
        ]));

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseHas('unavailabilities', [
            'reservation_id' => $this->reservation->id,
            'reason' => 'New reason',
        ]);
    });

    // Type switching
    it('replaces unavailability extension when switching to Capacity type', function () {
        $adminUser = $this->userWithPermissions([
            'manage_reservation_global',
            'manage_unavailability_global',
            'manage_capacity_reservation_global',
        ]);
        $group = $adminUser->groups()->sole();
        actingAs($adminUser);

        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
            'type' => ReservationType::Unavailability,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);
        Unavailability::factory()->create(['reservation_id' => $reservation->id]);

        $this->service->update($reservation, validReservationData([
            'date' => $this->start->copy()->addDays(3)->toDateString(),
            'start_time' => $this->start->format('H:i'),
            'end_time' => $this->end->format('H:i'),
            'type' => ReservationType::Capacity->value,
            'reserver_id' => $group->id,
            'reserver_type' => Group::class,
            'type_data' => ['max_people' => 10, 'cost' => 5],
        ]));

        assertDatabaseMissing('unavailabilities', ['reservation_id' => $reservation->id]);
        assertDatabaseHas('capacity_reservations', ['reservation_id' => $reservation->id]);
    });

    // Events
    it('does not fire ReservationUpdated event for unavailability', function () {
        Event::fake();
        actingAs($this->user);

        $this->service->update($this->reservation, validUnavailabilityData([
            'date' => $this->start->copy()->addDays(2)->toDateString(),
            'start_time' => $this->start->copy()->addDays(2)->setTime(10, 0)->format('H:i'),
            'end_time' => $this->start->copy()->addDays(2)->setTime(11, 30)->format('H:i'),
        ]));

        Event::assertNotDispatched(ReservationUpdated::class);
    });
});
