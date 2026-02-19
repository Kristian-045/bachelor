<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\User;
use App\Policies\CapacityReservationPolicy;
use App\Services\Interfaces\ReservationTypeServiceContract;
use Illuminate\Support\Facades\Gate;

class CapacityReservationService extends BaseService implements ReservationTypeServiceContract
{

    public function create(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->capacity()->create($typeData);
    }

    public function update(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->capacity()->update($typeData);
    }

    public function delete(Reservation|ReservationTemplate $reservation): void
    {
    }

    public static function attend(CapacityReservation $reservation, ?User $user = null): ActionResult
    {
        $user = $user ?? auth()->user();

        if (Gate::denies('attend', [CapacityReservation::class, $reservation, $user])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        $login_user = auth()->user();
        // Check if user is already attending
        if ($reservation->attendees()->where('user_id', $user->id)->exists()) {
            if ($login_user->id === $user->id) {
                return ActionResult::warning(__('toast.already_attending_self'));
            }
            return ActionResult::warning(__('toast.already_attending_other'));
        }

        return self::tryAction(static function () use ($reservation, $user) {
            // Attach user
            return $reservation->attendees()->attach($user->id);
        },
            $login_user->id === $user->id
                ? __('toast.attend_success_self')
                : __('toast.attend_success_other'),
            $login_user->id === $user->id
                ? __('toast.attend_error_self')
                : __('toast.attend_error_other')
        );
    }

    public static function cancelAttendance(CapacityReservation $reservation, ?User $user = null): ActionResult
    {
        $user = $user ?? auth()->user();

        if (Gate::denies('removeAttend', [CapacityReservation::class, $reservation, $user])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        $login_user = auth()->user();

        // Check if user is NOT attending
        if (!$reservation->attendees()->where('user_id', $user->id)->exists()) {
            if ($login_user->id === $user->id) {
                return ActionResult::warning(__('toast.not_attending_self'));
            }

            return ActionResult::warning(__('toast.not_attending_other'));
        }

        return self::tryAction(
            static function () use ($reservation, $user) {
                return $reservation->attendees()->detach($user->id);
            },
            $login_user->id === $user->id
                ? __('toast.remove_attend_success_self')
                : __('toast.remove_attend_success_other'),
            $login_user->id === $user->id
                ? __('toast.remove_attend_error_self')
                : __('toast.remove_attend_error_other')
        );
    }
}
