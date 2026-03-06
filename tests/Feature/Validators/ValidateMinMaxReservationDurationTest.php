<?php

use App\Data\ReservationType;
use App\Http\Requests\Validators\ValidateMinMaxReservationDuration;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

function makeDurationValidator(array $data): \Illuminate\Validation\Validator
{
    $validator = Validator::make($data, []);
    $validator->after(new ValidateMinMaxReservationDuration());
    return $validator;
}

beforeEach(function () {
    $this->sportField = SportField::factory()->create([
        'min_booking_duration' => 60,
        'max_booking_duration' => 120,
    ]);
    $this->start = Carbon::tomorrow()->setTime(10, 0);
});

describe('ValidateMinMaxReservationDuration', function () {
    // Passing cases
    it('passes when duration equals minimum booking duration', function () {
        $end = $this->start->copy()->addMinutes(60);

        $validator = makeDurationValidator(durationData($this->sportField, $this->start, $end));

        expect($validator->fails())->toBeFalse();
    });

    it('passes when duration equals maximum booking duration', function () {
        $end = $this->start->copy()->addMinutes(120);

        $validator = makeDurationValidator(durationData($this->sportField, $this->start, $end));

        expect($validator->fails())->toBeFalse();
    });

    it('passes when duration is between min and max', function () {
        $end = $this->start->copy()->addMinutes(90);

        $validator = makeDurationValidator(durationData($this->sportField, $this->start, $end));

        expect($validator->fails())->toBeFalse();
    });

    // Too short
    it('fails when duration is less than minimum booking duration', function () {
        $end = $this->start->copy()->addMinutes(59); // below 60 min minimum

        $validator = makeDurationValidator(durationData($this->sportField, $this->start, $end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('start_time'))->toBeTrue()
            ->and($validator->errors()->has('end_time'))->toBeTrue();
    });

    // Too long
    it('fails when duration exceeds maximum booking duration', function () {
        $end = $this->start->copy()->addMinutes(121); // above 120 min maximum

        $validator = makeDurationValidator(durationData($this->sportField, $this->start, $end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('start_time'))->toBeTrue()
            ->and($validator->errors()->has('end_time'))->toBeTrue();
    });

    // Unavailability bypass
    it('skips duration validation for unavailability even when below min', function () {
        $end = $this->start->copy()->addMinutes(10); // would normally fail min check

        $validator = makeDurationValidator(durationData($this->sportField, $this->start, $end, ReservationType::Unavailability));

        expect($validator->fails())->toBeFalse();
    });

    it('skips duration validation for unavailability even when exceeding max', function () {
        $end = $this->start->copy()->addDays(7); // would normally fail max check

        $validator = makeDurationValidator(durationData($this->sportField, $this->start, $end, ReservationType::Unavailability));

        expect($validator->fails())->toBeFalse();
    });

    // Error message contains the right limit value
    it('too short error references the sport fields min duration not a hardcoded value', function () {
        $customField = SportField::factory()->create([
            'min_booking_duration' => 45,
            'max_booking_duration' => 120,
        ]);
        $end = $this->start->copy()->addMinutes(30);

        $validator = makeDurationValidator(durationData($customField, $this->start, $end));

        expect($validator->errors()->first('start_time'))->toContain('45');
    });

    it('too long error references the sport fields max duration not a hardcoded value', function () {
        $customField = SportField::factory()->create([
            'min_booking_duration' => 30,
            'max_booking_duration' => 90,
        ]);
        $end = $this->start->copy()->addMinutes(120);

        $validator = makeDurationValidator(durationData($customField, $this->start, $end));

        expect($validator->errors()->first('start_time'))->toContain('90');
    });
});
