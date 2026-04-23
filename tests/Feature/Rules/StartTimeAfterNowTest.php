<?php

use App\Http\Requests\Rules\StartTimeAfterNow;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

function validateTimeAfterNow(array $data)
{
    return Validator::make($data, [
        'start_time' => [new StartTimeAfterNow],
    ]);
}

describe('StartTimeAfterNow', function () {
    it('passes when start time is in the future', function () {

        $future = Carbon::now()->addHour();

        $validator = validateTimeAfterNow([
            'date' => $future->toDateString(),
            'start_time' => $future->format('H:i'),
        ]);

        expect($validator->fails())->toBeFalse();
    });

    it('fails when start time is in the past', function () {

        $past = Carbon::now()->subHour();

        $validator = validateTimeAfterNow([
            'date' => $past->toDateString(),
            'start_time' => $past->format('H:i'),
        ]);

        expect($validator->fails())->toBeTrue();
    });

    it('passes when date or start_time is missing', function () {

        $validator = validateTimeAfterNow([
            'date' => null,
            'start_time' => null,
        ]);

        expect($validator->fails())->toBeFalse();
    });
});
