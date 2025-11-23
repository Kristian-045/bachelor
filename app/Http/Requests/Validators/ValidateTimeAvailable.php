<?php

namespace App\Http\Requests\Validators;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class ValidateTimeAvailable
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

        $start = Carbon::parse($data['date'].' '.$data['start_time']);
        $end   = Carbon::parse($data['date'].' '.$data['end_time']);

        $reservationId = $data['id'] ?? null;

        $conflict = Reservation::where('sport_field_id', $data['sport_field_id'])
            ->where('id', '!=', $reservationId)
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            })
            ->exists();

        if ($conflict) {
            $validator->errors()->add('reservation_data.date',
                __('validation.overlap_reservation'));
            $validator->errors()->add('reservation_data.start_time', ' ');
            $validator->errors()->add('reservation_data.end_time', ' ');
        }
    }
}
