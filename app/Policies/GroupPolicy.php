<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\Permission;
use App\Models\User;

class GroupPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function manageAny(User $user): bool
    {
        return $user->canPerform('create', 'group') ||
            $user->canPerform('update', 'group') ||
            $user->canPerform('delete', 'group') ||
            $user->canPerform('restore', 'group') ||
            $user->canPerformOnAnyGroup('manage', 'group_user') ||
            $user->canPerformOnAnyGroup('update', 'group');
    }

    public function view(?User $user, Group $group): bool
    {
        if ($group->is_public) {
            return true;
        }
        if ($user === null) {
            return false;
        }

        if ($group->users()->where('users.id', $user->id)->exists()) {
            return true;
        }

        return $user->canPerform('view_hidden', 'group', $group);
    }

    public function create(User $user): bool
    {
        return $user->canPerform('create', 'group');
    }

    public function update(User $user, Group $group): bool
    {
        return $user->canPerform('update', 'group', $group);
    }

    public function delete(User $user, Group $group): bool
    {
        return $user->canPerform('delete', 'group', $group);
    }

    public function restore(User $user, Group $group): bool
    {
        return $user->canPerform('restore', 'group') && $group->trashed();
    }

    public function manage_users(User $user, Group $group): bool
    {
        return $user->canPerform('manage', 'group_user', $group);
    }

    public function manage_roles(User $user, Group $group, ?array $permission_ids = []): bool
    {
        if ($permission_ids === null) {
            $permission_ids = [];
        }

        // can manage global permissions
        $is_attaching_global = Permission::whereIn('id', $permission_ids)
            ->where('scope', 'global')
            ->exists();
        if ($is_attaching_global) {
            return $user->canPerform('manage_global', 'permission');
        }

        return $user->canPerform('manage', 'role', $group);
    }
}
