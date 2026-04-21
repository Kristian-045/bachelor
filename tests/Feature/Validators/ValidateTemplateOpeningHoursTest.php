<?php

use App\Http\Requests\Validators\ValidateTemplateOpeningHours;
use App\Models\SportField;
use Illuminate\Support\Facades\Validator;

function makeTemplateOpeningHoursValidator(array $data): \Illuminate\Validation\Validator
{
    $validator = Validator::make($data, []);
    $validator->after(new ValidateTemplateOpeningHours());
    return $validator;
}

function sportFieldWithTemplateHours(array $overrides = []): SportField
{
    $defaultHours = array_fill(0, 7, ['open' => '08:00', 'close' => '18:00', 'closed' => false]);
    return SportField::factory()->create([
        'opening_hours' => array_replace($defaultHours, $overrides),
    ]);
}

describe('ValidateTemplateOpeningHours', function () {
    it('passes when template hours are within sport field opening hours', function () {
        $sportField = sportFieldWithTemplateHours();
        $data = [
            'sport_field_id' => $sportField->id,
            'days_of_week' => [1, 3, 5], // Mon, Wed, Fri
            'start_time' => '10:00',
            'end_time' => '12:00',
        ];

        $validator = makeTemplateOpeningHoursValidator($data);

        expect($validator->fails())->toBeFalse();
    });

    it('fails when sport field is closed on one of the selected days', function () {
        $sportField = sportFieldWithTemplateHours([
            3 => ['open' => '08:00', 'close' => '18:00', 'closed' => true], // Wed closed
        ]);
        $data = [
            'sport_field_id' => $sportField->id,
            'days_of_week' => [1, 3, 5],
            'start_time' => '10:00',
            'end_time' => '12:00',
        ];

        $validator = makeTemplateOpeningHoursValidator($data);

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('days_of_week'))->toBeTrue();
    });

    it('fails when start time is before sport field opens on any selected day', function () {
        $sportField = sportFieldWithTemplateHours([
            1 => ['open' => '11:00', 'close' => '18:00', 'closed' => false], // Mon opens at 11
        ]);
        $data = [
            'sport_field_id' => $sportField->id,
            'days_of_week' => [1, 3],
            'start_time' => '10:00', // Template starts at 10
            'end_time' => '12:00',
        ];

        $validator = makeTemplateOpeningHoursValidator($data);

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('start_time'))->toBeTrue();
    });

    it('fails when end time is after sport field closes on any selected day', function () {
        $sportField = sportFieldWithTemplateHours([
            5 => ['open' => '08:00', 'close' => '11:00', 'closed' => false], // Fri closes at 11
        ]);
        $data = [
            'sport_field_id' => $sportField->id,
            'days_of_week' => [1, 5],
            'start_time' => '10:00',
            'end_time' => '12:00', // Template ends at 12
        ];

        $validator = makeTemplateOpeningHoursValidator($data);

        expect($validator->fails())->toBeTrue()
            ->and($validator->errors()->has('end_time'))->toBeTrue();
    });

    it('returns early if sport field is not found', function () {
        $data = [
            'sport_field_id' => 99999,
            'days_of_week' => [1],
            'start_time' => '10:00',
            'end_time' => '12:00',
        ];

        $validator = makeTemplateOpeningHoursValidator($data);

        expect($validator->fails())->toBeFalse();
    });

    it('skips day if opening hours are missing for that day', function () {
        $sportField = sportFieldWithTemplateHours();
        // Manually remove a day from opening_hours
        $hours = $sportField->opening_hours;
        unset($hours[1]); // Remove Monday
        $sportField->update(['opening_hours' => $hours]);

        $data = [
            'sport_field_id' => $sportField->id,
            'days_of_week' => [1],
            'start_time' => '10:00',
            'end_time' => '12:00',
        ];

        $validator = makeTemplateOpeningHoursValidator($data);

        expect($validator->fails())->toBeFalse();
    });

    it('skips day if day index is invalid but opening hours exist for it', function () {
        $sportField = sportFieldWithTemplateHours([
            7 => ['open' => '08:00', 'close' => '18:00', 'closed' => false],
        ]);
        
        $data = [
            'sport_field_id' => $sportField->id,
            'days_of_week' => [7], // 7 is not in DayOfWeekEnum (0-6)
            'start_time' => '10:00',
            'end_time' => '12:00',
        ];

        $validator = makeTemplateOpeningHoursValidator($data);

        expect($validator->fails())->toBeFalse();
    });
});
