<?php

namespace App\Http\Requests\Validators;

use App\Data\ActionResult;
use App\Models\CapacityReservation;
use App\Models\User;

class ValidateAttendReservation
{
    public static function validate(
        CapacityReservation $reservation,
        User                $user
    ): ?ActionResult
    {
        if ($reservation->attendees()->where('user_id', $user->id)->exists()) {
            return ActionResult::warning(__('toast.already_attending_self'));
        }

        if ($reservation->attendees()->count() >= $reservation->max_people) {
            return ActionResult::warning(__('toast.reservation_full'));
        }

        //check capacity
        $currentCount = $reservation->attendees()->count();
        if ($currentCount >= $reservation->max_people) {
            return ActionResult::warning(__('toast.capacity_reservation_full'));
        }


        return null;
    }
}
