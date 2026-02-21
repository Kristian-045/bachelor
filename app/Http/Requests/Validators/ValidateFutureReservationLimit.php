<?php

namespace App\Http\Requests\Validators;

use App\Models\Reservation;
use App\Services\SettingService;
use Carbon\Carbon;
use Illuminate\Validation\Validator;

class ValidateFutureReservationLimit
{
    public function __invoke(Validator $validator): void
    {
        $data = $validator->getData()['reservation_data'] ?? [];

        if (!isset(
            $data['date'],
        )) {
            return;
        }

        // Skip validation if user has the permission to bypass the future limit
        if (auth()->user()?->canPerform('unlimited_future', 'reservation')) {
            return;
        }
        $limit_count = SettingService::get('reservation_user_days');
        $max_date = now()->addDays($limit_count)->startOfDay();

        if ($data['date'] > $max_date) {
            $validator->errors()->add(
                'reservation_data.date',
                __('validation.future_limit_exceeded', ['days' => $limit_count])
            );
        }

    }
}
