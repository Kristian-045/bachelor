<?php

use App\Http\Requests\Validators\ValidateAttendReservation;
use App\Models\CapacityReservation;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->reservation = CapacityReservation::factory()->create(['max_people' => 5]);
});

describe('ValidateAttendReservation', function () {
    it('returns null when user can attend', function () {
        $result = ValidateAttendReservation::validate($this->reservation, $this->user);

        expect($result)->toBeNull();
    });

    it('returns warning when user is already attending', function () {
        $this->reservation->attendees()->attach($this->user->id);

        $result = ValidateAttendReservation::validate($this->reservation, $this->user);

        expect($result->isWarning())->toBeTrue();
    });

    it('returns warning when reservation is full', function () {
        User::factory()->count(5)->create()->each(
            fn ($u) => $this->reservation->attendees()->attach($u->id)
        );

        $result = ValidateAttendReservation::validate($this->reservation, $this->user);

        expect($result->isWarning())->toBeTrue();
    });

    it('prioritizes already attending over full capacity', function () {
        $this->reservation->attendees()->attach($this->user->id);

        User::factory()->count(5)->create()->each(
            fn ($u) => $this->reservation->attendees()->attach($u->id)
        );

        $result = ValidateAttendReservation::validate($this->reservation, $this->user);

        expect($result->isWarning())->toBeTrue();
    });
});
