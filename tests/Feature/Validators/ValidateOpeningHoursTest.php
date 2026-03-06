<?php

use App\Http\Requests\Validators\ValidateOpeningHours;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

function makeOpeningHoursValidator(array $data): \Illuminate\Validation\Validator
{
    $validator = Validator::make($data, []);
    $validator->after(new ValidateOpeningHours());
    return $validator;
}

function sportFieldWithHours(array $overrides = []): SportField
{
    $defaultHours = array_fill(0, 7, ['open' => '08:00', 'close' => '18:00', 'closed' => false]);
    return SportField::factory()->create([
        'opening_hours' => array_replace($defaultHours, $overrides),
    ]);
}

describe('ValidateOpeningHours', function () {
    // Passing cases
    it('passes when reservation is within opening hours', function () {
        $sportField = sportFieldWithHours();
        $start = Carbon::now()->next(Carbon::MONDAY)->setTime(10, 0);
        $end = $start->copy()->addHours(2);

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeFalse();
    });

    it('passes when reservation starts exactly at opening time', function () {
        $sportField = sportFieldWithHours();
        $start = Carbon::now()->next(Carbon::MONDAY)->setTime(8, 0);
        $end = $start->copy()->addHours(1);

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeFalse();
    });

    it('passes when reservation ends exactly at closing time', function () {
        $sportField = sportFieldWithHours();
        $start = Carbon::now()->next(Carbon::MONDAY)->setTime(16, 0);
        $end = $start->copy()->setTime(18, 0);

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeFalse();
    });

    // Closed day
    it('fails when sport field is closed on the reservation day', function () {
        $monday = Carbon::now()->next(Carbon::MONDAY);
        $sportField = sportFieldWithHours([
            $monday->dayOfWeek => ['open' => '08:00', 'close' => '18:00', 'closed' => true],
        ]);

        $start = $monday->copy()->setTime(10, 0);
        $end = $start->copy()->addHours(2);

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('date'))->toBeTrue();
    });

    // Start time too early
    it('fails when reservation starts before opening time', function () {
        $sportField = sportFieldWithHours();
        $start = Carbon::now()->next(Carbon::MONDAY)->setTime(7, 0); // before 08:00
        $end = $start->copy()->addHours(2);

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('start_time'))->toBeTrue()
            ->and($validator->errors()->has('date'))->toBeFalse();
    });

    // End time too late
    it('fails when reservation ends after closing time', function () {
        $sportField = sportFieldWithHours();
        $start = Carbon::now()->next(Carbon::MONDAY)->setTime(17, 0);
        $end = $start->copy()->setTime(19, 0); // after 18:00

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('end_time'))->toBeTrue()
            ->and($validator->errors()->has('date'))->toBeFalse();
    });

    // Both violations at once
    it('fails on both start and end time when reservation spans outside hours', function () {
        $sportField = sportFieldWithHours();
        $start = Carbon::now()->next(Carbon::MONDAY)->setTime(6, 0); // before 08:00
        $end = $start->copy()->setTime(20, 0); // after 18:00

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('start_time'))->toBeTrue()
            ->and($validator->errors()->has('end_time'))->toBeTrue();
    });

    // Day-specific hours
    it('uses the correct opening hours for the day of the reservation', function () {
        // Sunday (index 0) closes at 14:00, rest close at 18:00
        $sunday = Carbon::now()->next(Carbon::SUNDAY);
        $sportField = sportFieldWithHours([
            $sunday->dayOfWeek => ['open' => '08:00', 'close' => '14:00', 'closed' => false],
        ]);

        $start = $sunday->copy()->setTime(13, 0);
        $end = $sunday->copy()->setTime(15, 0); // after Sunday's 14:00 close

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('end_time'))->toBeTrue();
    });

    it('passes on a day with different hours when within that days hours', function () {
        $sunday = Carbon::now()->next(Carbon::SUNDAY);
        $sportField = sportFieldWithHours([
            $sunday->dayOfWeek => ['open' => '10:00', 'close' => '14:00', 'closed' => false],
        ]);

        $start = $sunday->copy()->setTime(11, 0);
        $end = $sunday->copy()->setTime(13, 0);

        $validator = makeOpeningHoursValidator(openingHoursData($sportField, $start, $end));

        expect($validator->fails())->toBeFalse();
    });
});
