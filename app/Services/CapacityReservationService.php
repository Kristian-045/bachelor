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
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class CapacityReservationService extends BaseService implements ReservationTypeServiceContract
{
    public function store(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->capacity()->create(Arr::only($typeData, ['title', 'max_people', 'cost']));
    }

    public function update(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->capacity()->update(Arr::only($typeData, ['title', 'max_people', 'cost']));
    }

    public function destroy(Reservation|ReservationTemplate $reservation): void
    {
        $reservation->capacity()->delete();
    }

    public function attend(CapacityReservation $reservation, ?User $user = null): ActionResult
    {
        $user = $user ?? auth()->user();
        $base = $reservation->reservation ?? $reservation->reservationTemplate;

        if (Gate::denies('attend', [CapacityReservation::class, $base, $user])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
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

    public function cancelAttendance(ReservationAttendee $attendee): ActionResult
    {
        $login_user = auth()->user();
        $base = $attendee->capacityReservation->reservation ?? $attendee->capacityReservation->reservationTemplate;

        if (Gate::denies('removeAttend', [CapacityReservation::class, $attendee, $base])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryAction(
            static function () use ($attendee) {
                $attendee->delete(); // Delete the pivot row
                return null;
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
