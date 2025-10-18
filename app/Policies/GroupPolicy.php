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
//        dd('test');
        if ($group->is_public) {
            return true;
        }
        if ($user === null) {
            return false;
        }
        return $user->can('view_all_group_global');

    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_group_global');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Group $group): bool
    {
        return $user->can('edit_group_global') ||
            $user->can('edit_group_group', $group);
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
        return $user->can('manage_group-user_global') ||
            $user->can('manage_group-user_group', $group);
    }

    public function see_roles(User $user, Group $group): bool
    {
        return $user->can('see_role_global') ||
            $user->can('see_role_group', $group);
    }

    public function create_role(User $user, Group $group): bool
    {
        return $user->can('create_role_global') ||
            $user->can('create_role_group', $group);
    }
}
