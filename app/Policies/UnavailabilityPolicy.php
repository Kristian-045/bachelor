<?php

namespace App\Policies;

use App\Models\BaseReservation;
use App\Models\User;

class UnavailabilityPolicy
{
    public function create(?User $user, array $data = []): bool
    {
        return $user?->canPerform('manage', 'unavailability') ?? false;
    }

    public function edit(?User $user, BaseReservation $reservation): bool
    {
        return $user?->canPerform('manage', 'unavailability') ?? false;
    }

    public function update(?User $user, array $updatedData, BaseReservation $oldReservation): bool
    {

        return $user?->canPerform('manage', 'unavailability') ?? false;
    }

    public function delete(?User $user, BaseReservation $reservation): bool
    {
        return $user?->canPerform('manage', 'unavailability') ?? false;
    }

    public function view(?User $user, BaseReservation $reservation): bool
    {
        return true;
    }
}
