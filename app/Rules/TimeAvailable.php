<?php

namespace App\Rules;

use App\Models\Reservation;
use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class TimeAvailable implements ValidationRule, DataAwareRule
{
    protected array $data = [];

    public function setData(array $data): static
    {
        $this->data = $data;
        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $reservation = $this->data['reservation_data'] ?? [];

        $startDateTime = Carbon::parse($reservation['date'] . ' ' . $reservation['start_time']);
        $endDateTime = Carbon::parse($reservation['date'] . ' ' . $reservation['end_time']);

        $reservationId = $reservation['id'] ?? null;

        $conflict = Reservation::where('sport_field_id', $reservation['sport_field_id'])
            ->where('id', '!=', $reservationId)
            ->where(function ($q) use ($startDateTime, $endDateTime) {
                $q->where('start_time', '<', $endDateTime)
                    ->where('end_time', '>', $startDateTime);
            })
            ->exists();

        if ($conflict) {
            $fail('This time slot is already taken.');
        }
    }
}
