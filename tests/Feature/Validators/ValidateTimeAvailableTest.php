<?php

use App\Http\Requests\Validators\ValidateTimeAvailable;
use App\Models\Reservation;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

beforeEach(function () {
    $this->sportField = SportField::factory()->create();
    $this->start = Carbon::tomorrow()->setTime(10, 0);
    $this->end = Carbon::tomorrow()->setTime(12, 0);
});

function makeTimeAvailableValidator(array $data, ?int $updatingId = null): \Illuminate\Validation\Validator
{
    $validator = Validator::make($data, []);
    $validator->after(new ValidateTimeAvailable($updatingId));

    return $validator;
}

describe('ValidateTimeAvailable', function () {
    // No conflict
    it('passes when no reservations exist for the sport field', function () {
        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $this->start, $this->end));

        expect($validator->fails())->toBeFalse();
    });

    it('passes when existing reservation ends exactly when new one starts', function () {
        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start->copy()->subHours(2),
            'end_time' => $this->start, // ends exactly at new start
        ]);

        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $this->start, $this->end));

        expect($validator->fails())->toBeFalse();
    });

    it('passes when existing reservation starts exactly when new one ends', function () {
        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->end, // starts exactly at new end
            'end_time' => $this->end->copy()->addHours(2),
        ]);

        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $this->start, $this->end));

        expect($validator->fails())->toBeFalse();
    });

    it('passes when conflict is on a different sport field', function () {
        $otherField = SportField::factory()->create();
        Reservation::factory()->create([
            'sport_field_id' => $otherField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $this->start, $this->end));

        expect($validator->fails())->toBeFalse();
    });

    // Conflicts
    it('fails when new reservation fully overlaps an existing one', function () {
        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $this->start, $this->end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('date'))->toBeTrue()
            ->and($validator->errors()->has('start_time'))->toBeTrue()
            ->and($validator->errors()->has('end_time'))->toBeTrue();
    });

    it('fails when new reservation starts inside an existing one', function () {
        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $newStart = $this->start->copy()->addMinutes(30);
        $newEnd = $this->end->copy()->addMinutes(30);

        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $newStart, $newEnd));

        expect($validator->fails())->toBeTrue();
    });

    it('fails when new reservation ends inside an existing one', function () {
        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $newStart = $this->start->copy()->subMinutes(30);
        $newEnd = $this->start->copy()->addMinutes(30);

        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $newStart, $newEnd));

        expect($validator->fails())->toBeTrue();
    });

    it('fails when new reservation fully contains an existing one', function () {
        Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start->copy()->addMinutes(15),
            'end_time' => $this->end->copy()->subMinutes(15),
        ]);

        $validator = makeTimeAvailableValidator(reservationData($this->sportField, $this->start, $this->end));

        expect($validator->fails())->toBeTrue();
    });

    // Updating
    it('passes when the conflicting reservation is the one being updated', function () {
        $existing = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $validator = makeTimeAvailableValidator(
            reservationData($this->sportField, $this->start, $this->end),
            $existing->id
        );

        expect($validator->fails())->toBeFalse();
    });

    it('fails when a different reservation conflicts during update', function () {
        $existing = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start,
            'end_time' => $this->end,
        ]);

        $otherReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'start_time' => $this->start->copy()->addMinutes(30),
            'end_time' => $this->end->copy()->addMinutes(30),
        ]);

        $validator = makeTimeAvailableValidator(
            reservationData($this->sportField, $this->start->copy()->addMinutes(30), $this->end->copy()->addMinutes(30)),
            $existing->id // updating $existing, but $otherReservation still conflicts
        );

        expect($validator->fails())->toBeTrue();
    });
});
