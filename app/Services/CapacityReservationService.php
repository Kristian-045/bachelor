<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\Validators\ValidateAttendReservation;
use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\ReservationAttendee;
use App\Models\ReservationTemplate;
use App\Models\User;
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
        $reservation->capacity()->delete();
    }

    public static function attend(CapacityReservation $reservation, ?User $user = null): ActionResult
    {
        $user = $user ?? auth()->user();

        if (Gate::denies('attend', [CapacityReservation::class, $reservation, $user])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(static function () use ($reservation, $user) {
            // Lock reservation row to prevent race conditions and overbooking
            $lockedReservation = CapacityReservation::where('id', $reservation->id)
                ->lockForUpdate()
                ->first();

            if ($validation = ValidateAttendReservation::validate($lockedReservation, $user)) {
                return $validation;
            }
            // Attach user
            $lockedReservation->attendees()->attach($user->id);
        },
            auth()->id() === $user->id
                ? __('toast.attend_success_self')
                : __('toast.attend_success_other'),
            auth()->id() === $user->id
                ? __('toast.attend_error_self')
                : __('toast.attend_error_other')
        );
    }

    public static function cancelAttendance(ReservationAttendee $attendee): ActionResult
    {
        $login_user = auth()->user();

        if (Gate::denies('removeAttend', [$attendee->capacityReservation, $attendee->user])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($attendee) {
                return $attendee->delete(); // Delete the pivot row
            },
            $login_user->id === $attendee->user_id
                ? __('toast.remove_attend_success_self')
                : __('toast.remove_attend_success_other'),
            $login_user->id === $attendee->user_id
                ? __('toast.remove_attend_error_self')
                : __('toast.remove_attend_error_other')
        );
    }
}
