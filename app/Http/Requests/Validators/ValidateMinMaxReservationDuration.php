<?php

namespace App\Http\Requests\Validators;

use App\Data\ReservationType;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class ValidateMinMaxReservationDuration
{
    public function __invoke(Validator $validator): void
    {

   $data = $validator->getData()['reservation_data'] ?? [];
        if (!isset(
            $data['sport_field_id'],
            $data['date'],
            $data['start_time'],
            $data['end_time'],
            $data['type']
        )) {
            return;
        }
        $data = $validator->getData()['reservation_data'] ?? [];

        if (ReservationType::from($data['type']) === ReservationType::Unavailability) {
            return;
        }

        $start = Carbon::parse($data['date'] . ' ' . $data['start_time']);
        $end = Carbon::parse($data['date'] . ' ' . $data['end_time']);

        $sport_field = SportField::findOrFail($data['sport_field_id']);
        $min_duration = $sport_field->min_booking_duration;
        $max_duration = $sport_field->max_booking_duration;

        $duration_minutes = $start->diffInMinutes($end);
        if ($duration_minutes < $min_duration) {
            $validator->errors()->add(
                'reservation_data.start_time',
                __('validation.reservation_duration_too_short', ['minutes' => $min_duration])
            );
            $validator->errors()->add('reservation_data.end_time', ' ');
        } else if ($duration_minutes > $max_duration) {
            $validator->errors()->add(
                'reservation_data.start_time',
                __('validation.reservation_duration_too_long', ['minutes' => $max_duration])
            );
            $validator->errors()->add('reservation_data.end_time', ' ');
        }

    }
}
