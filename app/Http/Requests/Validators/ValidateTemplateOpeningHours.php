<?php

namespace App\Http\Requests\Validators;

use App\Data\DayOfWeekEnum;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class ValidateTemplateOpeningHours
{
    public function __invoke(Validator $validator): void
    {
        $data = $validator->getData()['reservation_data'] ?? [];

        if (!isset(
            $data['sport_field_id'],
            $data['days_of_week'],
            $data['start_time'],
            $data['end_time']
        )) {
            return;
        }

        $sportField = SportField::find($data['sport_field_id']);
        if (!$sportField) {
            return;
        }

        $daysOfWeek = $data['days_of_week'];
        $startTime = Carbon::parse($data['start_time']);
        $endTime = Carbon::parse($data['end_time']);

        $closedDays = [];
        $startTimeConflicts = [];
        $endTimeConflicts = [];

        foreach ($daysOfWeek as $dayIndex) {
            $openHours = $sportField->opening_hours[$dayIndex] ?? null;

            if (!$openHours) {
                continue;
            }

            $dayEnum = DayOfWeekEnum::tryFrom((int) $dayIndex);
            if (!$dayEnum) {
                continue;
            }

            // Field closed on this day
            if ($openHours['closed']) {
                $closedDays[] = __($dayEnum->label());
                continue;
            }

            $sportFieldOpenTime = Carbon::parse($openHours['open']);
            $sportFieldCloseTime = Carbon::parse($openHours['close']);

            $startTooEarly = $sportFieldOpenTime->gt($startTime);
            $endTooLate = $sportFieldCloseTime->lt($endTime);

            if ($startTooEarly) {
                $startTimeConflicts[] = __(
                    'validation.sport_field_hours_conflict_start',
                    [
                        'day' => __($dayEnum->label()),
                        'open' => $openHours['open'],
                    ]
                );
            }

            if ($endTooLate) {
                $endTimeConflicts[] = __(
                    'validation.sport_field_hours_conflict_end',
                    [
                        'day' => __($dayEnum->label()),
                        'close' => $openHours['close'],
                    ]
                );
            }
        }

        // Closed days error
        if (!empty($closedDays)) {
            $validator->errors()->add(
                'reservation_data.days_of_week',
                __('validation.sport_field_closed_on_days', [
                    'days' => implode(', ', $closedDays),
                ])
            );
        }

        // Start time errors
        if (!empty($startTimeConflicts)) {
            $validator->errors()->add(
                'reservation_data.start_time', implode(' ', $startTimeConflicts)
            );
        }

        // End time errors
        if (!empty($endTimeConflicts)) {
            $validator->errors()->add(
                'reservation_data.end_time', implode(' ', $endTimeConflicts)
            );
        }
    }
}
