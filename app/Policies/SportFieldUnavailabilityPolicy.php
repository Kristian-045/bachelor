<?php

namespace App\Policies;

use App\Models\User;

class SportFieldUnavailabilityPolicy
{
    function create(User $user): bool
    {
        if ($user->canPerform('manage', 'sport_field')) {
            return true;
        }
        return false;
    }

    function update(User $user): bool
    {
        if ($user->canPerform('manage', 'sport_field')) {
            return true;
        }
        return false;
    }

    function delete(User $user): bool
    {
        if ($user->canPerform('manage', 'sport_field')) {
            return true;
        }
        return false;
    }
}
