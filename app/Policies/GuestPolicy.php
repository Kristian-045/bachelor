<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\User;

class GuestPolicy
{
    public function viewDetails(User $user, Guest $guest): bool
    {
        return $user->canPerform('manage', 'user');
    }

    public function update(User $user, Guest $guest): bool
    {
        return $user->canPerform('manage', 'user');
    }

    public function delete($user, Guest $guest): bool
    {
        return $user->canPerform('manage', 'user');
    }
}
