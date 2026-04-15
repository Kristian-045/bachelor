<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\User;

class GuestPolicy
{
    public function manageAny(User $user): bool
    {
        return $user->canPerform('manage', 'guest');
    }

    public function viewDetails(User $user, Guest $guest): bool
    {
        return $user->canPerform('manage', 'guest');
    }

    public function update(User $user, Guest $guest): bool
    {
        return $user->canPerform('manage', 'guest') && !$guest->trashed();
    }

    public function delete(User $user, Guest $guest): bool
    {
        return $user->canPerform('manage', 'guest') && !$guest->trashed();
    }

    public function restore(User $user, Guest $guest): bool
    {
        return $user->canPerform('manage', 'guest') && $guest->trashed();
    }
}
