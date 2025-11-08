<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Group $group): bool
    {
        if ($group->is_public) {
            return true;
        }
        if ($user === null) {
            return false;
        }

        return $user->canPerform('view_hidden', 'group', $group);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->canPerform('create', 'group');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Group $group): bool
    {
        return $user->canPerform('update', 'group', $group);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Group $group): bool
    {
        return false;
    }

    public function manage_users(User $user, Group $group): bool
    {
        return $user->canPerform('manage', 'group_user', $group);
    }


    public function manage_roles(User $user, Group $group): bool
    {
        return $user->canPerform('manage', 'role', $group);
    }

    public function manage_reservations(User $user, Group $group): bool
    {
        return $user->canPerform('manage', 'reservation', $group);
    }
}
