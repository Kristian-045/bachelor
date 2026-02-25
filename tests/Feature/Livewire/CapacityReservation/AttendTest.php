<?php

use App\Data\ActionResult;
use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\User;
use App\Services\CapacityReservationService;
use Livewire\Volt\Volt;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->reservation = Reservation::factory()->capacity()->create();
    $this->capacityReservation = CapacityReservation::factory()
        ->forReservation($this->reservation)
        ->withMaxPeople(5)
        ->create();
});

// --- mount / setData ---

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

// --- attend ---

it('calls the capacity reservation service to attend', function () {
    actingAs($this->user);

    $this->mock(CapacityReservationService::class)
        ->shouldReceive('attend')
        ->once()
        ->withArgs(function ($capacity, $user) {
            return $capacity && $user
                && $capacity->is($this->capacityReservation)
                && $user->is($this->user);
        })
        ->andReturn(ActionResult::success('test'));

    Volt::test('components.calendar.attend', ['reservation' => $this->reservation])
        ->call('attend')
        ->assertDispatched("reservation-slot-refresh-{$this->reservation->id}");
});

// --- cancelAttendance ---

it('cancels attendance successfully', function () {
    $this->capacityReservation->attendees()->attach($this->user->id);
    $pivot = $this->capacityReservation->attendees()->where('user_id', $this->user->id)->first()->pivot;
    actingAs($this->user);

    $this->mock(CapacityReservationService::class)
        ->shouldReceive('cancelAttendance')
        ->once()
        ->withArgs(function ($passedPivot) use ($pivot) {
            // Verify that the pivot model passed to the service
            // is the one belonging to our user and reservation
            return $passedPivot instanceof \App\Models\ReservationAttendee
                && $passedPivot->user_id === $this->user->id
                && $passedPivot->capacity_reservation_id === $this->capacityReservation->id;
        })
        ->andReturn(ActionResult::success('Attendance cancelled'));


    Volt::test('components.calendar.attend', ['reservation' => $this->reservation])
        ->call('cancelAttendance')
        ->assertDispatched("reservation-slot-refresh-{$this->reservation->id}");
});
