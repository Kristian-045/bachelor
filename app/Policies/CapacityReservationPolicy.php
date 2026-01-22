<?php

namespace App\Policies;

use App\Data\ActionResult;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CapacityReservationPolicy
{

    public function create(?User $user, array $data = []): bool
    {
        return $this->canManageCapacityReservation($user, $data);
    }

    public function edit(?User $user, Reservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation->toArray());
    }

    public function update(?User $user, array $updatedData, Reservation $oldReservation): bool
    {
        return $this->canManageCapacityReservation($user, $updatedData);
    }

    public function delete(?User $user, Reservation $reservation): bool
    {
        return $this->canManageCapacityReservation($user, $reservation->toArray());
    }

    public function view(?User $user, CapacityReservation $reservation): bool
    {
        return true;
    }

    private function canManageCapacityReservation(?User $user, array $reservation): bool
    {
        // Guest
        if ($user === null) {
            return false;
        }

        // User can manage all reservation
        if ($user->canPerform('manage', 'capacity_reservation')) {
            return true;
        }

        // User can manage group reservations
        if ($reservation['reserver_type'] === Group::class) {
            $group = Group::find($reservation['reserver_id']);

            if ($group && $group->exists() && $user->canPerform('manage', 'capacity_reservation', $group)) {
                return true;
            }
        }

        return false;
    }
}
