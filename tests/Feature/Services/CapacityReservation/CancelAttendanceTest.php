<?php

use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\ReservationAttendee;
use App\Models\User;
use App\Services\CapacityReservationService;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(CapacityReservationService::class);

    $this->admin = $this->userWithPermissions('manage_capacity_reservation_global');
    $this->user = User::factory()->create();

    $this->reservation = Reservation::factory()->upcoming()->capacity()->create();
    $this->capacityReservation = CapacityReservation::factory()->create([
        'reservation_id' => $this->reservation->id,
        'max_people' => 10,
    ]);
});

describe('CapacityReservationService - cancelAttendance', function () {

    it('prevents guest from cancelling attendance', function () {
        $this->capacityReservation->attendees()->attach($this->user->id);
        $attendee = ReservationAttendee::where('user_id', $this->user->id)->first();

        $result = $this->service->cancelAttendance($attendee);

        expect($result->isSuccess())->toBeFalse();
    });

    it('prevents user from cancelling another users attendance without permission', function () {
        $otherUser = User::factory()->create();
        $this->capacityReservation->attendees()->attach($otherUser->id);
        $attendee = ReservationAttendee::where('user_id', $otherUser->id)->first();

        actingAs($this->user);

        $result = $this->service->cancelAttendance($attendee);

        expect($result->isSuccess())->toBeFalse();
    });

    it('allows user to cancel their own attendance', function () {
        $this->capacityReservation->attendees()->attach($this->user->id);
        $attendee = ReservationAttendee::where('user_id', $this->user->id)->first();

        actingAs($this->user);

        $result = $this->service->cancelAttendance($attendee);

        expect($result->isSuccess())->toBeTrue()
            ->and($this->capacityReservation->attendees()->where('user_id', $this->user->id)->exists())->toBeFalse();
    });

    it('allows admin to cancel another users attendance', function () {
        $this->capacityReservation->attendees()->attach($this->user->id);
        $attendee = ReservationAttendee::where('user_id', $this->user->id)->first();

        actingAs($this->admin);

        $result = $this->service->cancelAttendance($attendee);

        expect($result->isSuccess())->toBeTrue()
            ->and($this->capacityReservation->attendees()->where('user_id', $this->user->id)->exists())->toBeFalse();
    });
});
