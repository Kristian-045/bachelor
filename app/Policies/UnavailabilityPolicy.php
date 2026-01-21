<?php

namespace App\Policies;

use App\Models\Unavailability;
use App\Models\User;

class UnavailabilityPolicy
{
    public function create(?User $user, array $data = []): bool
    {
        return $user?->canPerform('manage', 'unavailability') ?? false;
    }

    public function update(?User $user, array $updatedData, Unavailability $oldReservation): bool
    {
        return $user?->canPerform('manage', 'unavailability') ?? false;
    }

    public function delete(?User $user, Unavailability $reservation): bool
    {
        return $user?->canPerform('manage', 'unavailability') ?? false;
    }

    public function view(?User $user, Unavailability $reservation): bool
    {
        return true;
    }
}
