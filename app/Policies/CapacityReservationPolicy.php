<?php

namespace App\Policies;

use App\Models\BaseReservation;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\User;

class CapacityReservationPolicy
{

    public function create(?User $user, array $data = []): bool
    {
        return $this->canManageCapacityReservation($user, $data);
    }

    public function edit(?User $user, BaseReservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation);
    }

    public function update(?User $user, array $updatedData, BaseReservation $oldReservation): bool
    {
        return $this->canManageCapacityReservation($user, $updatedData);
    }

    public function delete(?User $user, BaseReservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation);
    }

    public function view(?User $user, CapacityReservation $reservation): bool
    {
        return true;
    }

    public function manageAttendees(?User $user, CapacityReservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation);
    }

    public function attend(?User $login_user, CapacityReservation $reservation, User $user): bool
    {
        if ($login_user->id === $user->id) {
            return true;
        }

        return $this->canManageCapacityReservation($login_user, $reservation);
    }

    public function removeAttend(User $login_user, CapacityReservation $reservation, User $user): bool
    {
        if ($login_user->id === $user->id) {
            return true;
        }

        return $this->canManageCapacityReservation($login_user, $reservation);
    }

    private function canManageCapacityReservation(?User $user, BaseReservation|CapacityReservation|array $reservation): bool
    {
        if ($user === null) {
            return false;
        }

        // Global permission
        if ($user->canPerform('manage', 'capacity_reservation')) {
            return true;
        }

        // Extract reserver_type and reserver_id depending on input
        $reserverType = is_array($reservation) ? ($reservation['reserver_type'] ?? null) : $reservation->reserver_type;
        $reserverId = is_array($reservation) ? ($reservation['reserver_id'] ?? null) : $reservation->reserver_id;

        if ($reserverType === Group::class && $reserverId) {
            // Only load Group if needed
            $group = $reservation instanceof BaseReservation ? $reservation->reserver : Group::find($reserverId);

            if ($group && $user->canPerform('manage', 'capacity_reservation', $group)) {
                return true;
            }
        }

        return false;
    }
}
