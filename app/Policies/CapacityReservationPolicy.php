<?php

namespace App\Policies;

use App\Data\ActionResult;
use App\Models\CapacityReservation;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CapacityReservationPolicy
{

    public function create(): true
    {
        return true;
    }
    public function store(?User $user, array $data = []): bool
    {
        // Only logged-in users can create capacity reservations
        if ($user === null) return false;

        // Determine scope (group or global)
        $groupId = $data['reserver_type'] === Group::class ? $data['reserver_id'] ?? null : null;

        return $user->canPerform('manage', 'capacity_reservation', $groupId ? Group::find($groupId) : null);
    }

    public function update(?User $user, array $updatedData, CapacityReservation $oldReservation): bool
    {
        if ($user === null) return false;

        return $user->canPerform('manage', 'capacity_reservation');
    }

    public function delete(?User $user, CapacityReservation $reservation): bool
    {
        if ($user === null) return false;

        return $user->canPerform('manage', 'capacity_reservation');
    }

    public function view(?User $user, CapacityReservation $reservation): bool
    {
        return true;
    }
}
