<?php

use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\User;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->reservation = Reservation::factory()->upcoming()->capacity()->create();
    $this->capacityReservation = CapacityReservation::factory()
        ->forReservation($this->reservation)
        ->withMaxPeople(5)
        ->create();
});

describe('CapacityReservationAttend - mount', function () {
    it('sets isAttending to false when user is not attending', function () {
        actingAs($this->user);

        Volt::test('components.calendar.attend', ['reservation' => $this->reservation])
            ->assertSet('isAttending', false)
            ->assertSet('attendeePivot', null);
    });

    it('sets isAttending to true when user is attending', function () {
        $this->capacityReservation->attendees()->attach($this->user->id);
        actingAs($this->user);

        Volt::test('components.calendar.attend', ['reservation' => $this->reservation])
            ->assertSet('isAttending', true);
    });

    it('sets isMyReservation to true when user is the reserver', function () {
        $this->reservation->update([
            'reserver_type' => User::class,
            'reserver_id' => $this->user->id,
        ]);
        actingAs($this->user);

        Volt::test('components.calendar.attend', ['reservation' => $this->reservation])
            ->assertSet('isMyReservation', true);
    });

    it('sets isMyReservation to false when user is not the reserver', function () {
        actingAs($this->user);

        Volt::test('components.calendar.attend', ['reservation' => $this->reservation])
            ->assertSet('isMyReservation', false);
    });
});

describe('CapacityReservationAttend - attend', function () {
    it('attends reservation successfully', function () {
        actingAs($this->user);

        Volt::test('components.calendar.attend', [
            'reservation' => $this->reservation,
        ])
            ->call('attend')
            ->assertDispatched("reservation-slot-refresh-{$this->reservation->id}");

        // assert user is attached
        assertDatabaseHas('reservation_attendees', [
            'user_id' => $this->user->id,
            'capacity_reservation_id' => $this->capacityReservation->id,
        ]);
    });
});

describe('CapacityReservationAttend - cancelAttendance', function () {
    it('cancels attendance successfully', function () {
        actingAs($this->user);

        // user is already attending
        $this->capacityReservation->attendees()->attach($this->user->id);

        Volt::test('components.calendar.attend', [
            'reservation' => $this->reservation,
        ])
            ->call('cancelAttendance')
            ->assertDispatched("reservation-slot-refresh-{$this->reservation->id}");

        // assert pivot row removed
        assertDatabaseMissing('reservation_attendees', [
            'user_id' => $this->user->id,
            'capacity_reservation_id' => $this->capacityReservation->id,
        ]);
    });
});
