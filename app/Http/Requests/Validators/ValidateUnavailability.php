<?php

namespace App\Http\Requests\Validators;


use App\Models\SportFieldUnavailability;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class ValidateUnavailability
{
    public function __invoke(Validator $validator)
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

        $start_time = Carbon::parse($data['date'].' '.$data['start_time']);
        $end_time   = Carbon::parse($data['date'].' '.$data['end_time']);

        $conflict = SportFieldUnavailability::where('sport_field_id', $data['sport_field_id'])
        ->where('start_time', '<',$end_time)
        ->where('end_time', '>',$start_time)
        ->exists();

        if ($conflict) {
            $validator->errors()->add('reservation_data.date',
                __('validation.overlap_unavailability'));
            $validator->errors()->add('reservation_data.start_time', ' ');
            $validator->errors()->add('reservation_data.end_time', ' ');
        }

    }
}
