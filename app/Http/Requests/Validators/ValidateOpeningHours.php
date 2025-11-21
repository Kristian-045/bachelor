<?php

namespace App\Http\Requests\Validators;

use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class ValidateOpeningHours
{
    public function __invoke(Validator $validator): void
    {
        $data = $validator->getData()['reservation_data'] ?? [];
        if (!isset(
            $data['sport_field_id'],
            $data['date'],
            $data['start_time'],
            $data['end_time']
        )) {
            return;
        }

        $day_index = Carbon::parse($data['date'])->dayOfWeek;
        $open_hours = SportField::find($data['sport_field_id'])->opening_hours[$day_index];

        if ($open_hours['closed']) {
            $validator->errors()->add('reservation_data.date', __('validation.sport_field_closed'));
            $validator->errors()->add('reservation_data.start_time', '');
            $validator->errors()->add('reservation_data.end_time', '');
            return;
        }

        $sport_field_open_time = Carbon::parse($open_hours['open']);
        $sport_field_end_time = Carbon::parse($open_hours['close']);
        $reservation_start_time = Carbon::parse($data['start_time']);
        $reservation_end_time = Carbon::parse($data['end_time']);

        if ($sport_field_open_time->gt($reservation_start_time)) {
            $validator->errors()->add('reservation_data.start_time',
                __('validation.sport_field_will_open_at',['time'=>$open_hours['open']]));
        }
        if ($sport_field_end_time->lt($reservation_end_time)) {
            $validator->errors()->add('reservation_data.end_time',
                __('validation.sport_field_will_close_at',['time'=>$open_hours['close']]));
        }
    }
}
