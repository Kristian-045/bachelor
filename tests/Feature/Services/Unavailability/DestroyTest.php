<?php

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\Unavailability;
use App\Services\ReservationService;
use Carbon\Carbon;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(ReservationService::class);
    $this->sportField = SportField::factory()->create([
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
        'reason' => 'Maintenance',
    ]);
});

describe('UnavailabilityReservation - destroy', function () {
    // Auth & Permission
    it('denies user without permission from deleting unavailability reservation', function () {
        $userWithoutPermission = $this->userWithPermissions(['manage_reservation_global']);
        actingAs($userWithoutPermission);

        $result = $this->service->destroy($this->reservation);

        expect($result->isError())->toBeTrue();
    });

    it('allows user with permission to delete unavailability reservation', function () {
        actingAs($this->user);

        $result = $this->service->destroy($this->reservation);

        expect($result->isSuccess())->toBeTrue();

        assertDatabaseMissing('unavailabilities', ['id' => $this->unavailability->id]);
    });


});
