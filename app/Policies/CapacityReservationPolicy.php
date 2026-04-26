<?php

namespace App\Policies;

use App\Models\BaseReservation;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\ReservationAttendee;
use App\Models\User;

class CapacityReservationPolicy
{
    public function store(?User $user, array|BaseReservation $data = []): bool
    {
        return $this->canManageCapacityReservation($user, $data);
    }

    public function edit(?User $user, BaseReservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation);
    }

    public function update(?User $user, array|BaseReservation $updatedData, ?BaseReservation $oldReservation = null): bool
    {
        return $this->canManageCapacityReservation($user, $updatedData);
    }

    public function delete(?User $user, BaseReservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation);
    }

    public function view(?User $user, CapacityReservation|BaseReservation $reservation): bool
    {
        return true;
    }

    public function viewAttendees(?User $user, CapacityReservation|BaseReservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation);
    }

    public function manageAttendees(?User $user, CapacityReservation|BaseReservation $reservation): bool
    {
        if ($this->isPastReservation($reservation) && ! $user?->canPerform('manage_old', 'reservation')) {
            return false;
        }

        return $this->canManageCapacityReservation($user, $reservation);
    }

    public function attend(User $login_user, CapacityReservation|BaseReservation $reservation, User $user): bool
    {
        if ($this->isPastReservation($reservation) && ! $login_user->canPerform('manage_old', 'reservation')) {
            return false;
        }

        if ($login_user->id === $user->id) {
            return true;
        }

        return $this->canManageCapacityReservation($login_user, $reservation);
    }

    public function removeAttend(User $login_user, ReservationAttendee $attendee, CapacityReservation|BaseReservation $reservation): bool
    {
        if ($this->isPastReservation($reservation) && ! $login_user->canPerform('manage_old', 'reservation')) {
            return false;
        }

        if ($login_user->id === $attendee->user_id) {
            return true;
        }

        return $this->canManageCapacityReservation($login_user, $reservation);
    }

    private function isPastReservation(CapacityReservation|BaseReservation $reservation): bool
    {
        $base = $reservation instanceof CapacityReservation
            ? ($reservation->reservation ?? $reservation->reservationTemplate)
            : $reservation;

        return $base instanceof Reservation && $base->start_time->isPast();
    }

    private function canManageCapacityReservation(?User $user, BaseReservation|CapacityReservation|array|null $reservation): bool
    {
        if ($user === null || $reservation === null) {
            return false;
        }

        // Global permission check
        if ($user->canPerform('manage', 'capacity_reservation')) {
            return true;
        }

        // Extract reserver info
        $reserverType = null;
        $reserverId = null;

        if ($reservation instanceof BaseReservation) {
            $reserverType = $reservation->reserver_type;
            $reserverId = $reservation->reserver_id;
        } elseif ($reservation instanceof CapacityReservation) {
            // Avoid this path if possible by passing BaseReservation directly to policy methods
            $reservation->loadMissing(['reservation', 'reservationTemplate']);
            $parent = $reservation->reservation ?? $reservation->reservationTemplate;
            $reserverType = $parent?->reserver_type;
            $reserverId = $parent?->reserver_id;
        } elseif (is_array($reservation)) {
            $reserverType = $reservation['reserver_type'] ?? null;
            $reserverId = $reservation['reserver_id'] ?? null;
        }

        if ($reserverType === Group::class && $reserverId) {
            $group = Group::find($reserverId);

            if ($group && $user->canPerform('manage', 'capacity_reservation', $group)) {
                return true;
            }
        }

        return false;
    }
}
