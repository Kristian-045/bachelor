<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canPerform('manage', 'user') || $user->canPerform('view', 'user');
    }

    public function manageAny(?User $user): bool
    {
        return $user?->canPerform('manage', 'user') || $user?->canPerform('view', 'user');
    }

    public function view(User $user, $detailUser): bool
    {
        if ($detailUser->id === $user->id) {
            return true;
        }

        return $user->canPerform('manage', 'user') || $user->canPerform('view', 'user');
    }

    public function create(User $user): bool
    {
        return $user->canPerform('manage', 'user');
    }

    public function update(User $user, User $updatedUser): bool
    {
        if ($updatedUser->trashed()) {
            return false;
        }

        if ($user->id === $updatedUser->id) {
            return true;
        }

        return $user->canPerform('manage', 'user');
    }

    public function delete(User $user, User $deletedUser): bool
    {
        if ($deletedUser->trashed()) {
            return false;
        }

        if ($user->canPerform('manage', 'user')) {
            return true;
        }

        if ($user->id === $deletedUser->id) {
            return true;
        }

        return false;
    }

    public function restore(User $user, User $restoredUser): bool
    {
        return $user->canPerform('manage', 'user') && $restoredUser->trashed();
    }
}
