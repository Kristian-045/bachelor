<?php

namespace App\Http\Requests\Validators;

use App\Models\SportFieldUnavailability;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class ValidateOverlappingUnavailability
{
    public function __invoke(Validator $validator): void
    {
        $data = $validator->getData()['form_data'] ?? [];

        if (!isset(
            $data['sport_field_id'],
            $data['start_time'],
            $data['end_time']
        )) {
            return;
        }

        $start = Carbon::parse($data['start_time']);
        $end = Carbon::parse($data['end_time']);


        $conflict = SportFieldUnavailability::where('sport_field_id', $data['sport_field_id'])
            ->where('id', '!=', $data['id'] ?? 0 )
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();

        if ($conflict) {
            $validator->errors()->add('form_data.start_time', __('validation.overlap_unavailability'));
            $validator->errors()->add('form_data.end_time', __('validation.overlap_unavailability'));
        }
    }
}
