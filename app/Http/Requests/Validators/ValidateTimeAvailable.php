<?php

namespace App\Http\Requests\Validators;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

readonly class ValidateTimeAvailable
{
    public function __construct(private ?int $updatingId = null)
    {
    }

    public function __invoke(Validator $validator): void
    {
        $data = $validator->getData();

        $start = $data['start_time'];
        $end = $data['end_time'];


        $conflict = Reservation::where('sport_field_id', $data['sport_field_id'])
            ->where('id', '!=', $this->updatingId)
            ->where(function ($q) use ($start, $end) {
                $q->where('start_time', '<', $end)
                    ->where('end_time', '>', $start);
            })
            ->exists();

        if ($conflict) {
            $validator->errors()->add('date',
                __('validation.overlap_reservation'));
            $validator->errors()->add('start_time', ' ');
            $validator->errors()->add('end_time', ' ');
        }
    }
}
