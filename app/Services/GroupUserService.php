<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Group;
use App\Models\GroupUser;
use Illuminate\Support\Facades\Gate;

class GroupUserService extends BaseService
{
    public static function attachUsers(Group $group, array $users_ids): ActionResult
    {
        if (empty($users_ids)) {
            return ActionResult::warning(__('No users provided'));
        }

        if (Gate::denies('manage_users', $group)) {
            return ActionResult::error(self::$unauthorizedMessage);
        }

        $default_role_id = $group->roles()->where('default', true)->first()?->id;
        if (! $default_role_id) {
            return ActionResult::error(__('No default role configured'));
        }

        $users = collect($users_ids)
            ->mapWithKeys(fn ($id) => [$id => ['role_id' => $default_role_id]])
            ->toArray();

        return self::tryAction(
            static fn () => $group->users()->syncWithoutDetaching($users),
            __('Users added to group'),
            __('Failed to attach users')
        );
    }

    public static function updateRole(GroupUser $group_user, int $role_id): ActionResult
    {
        if (Gate::denies('manage_users', $group_user->group)) {
            return ActionResult::error(self::$unauthorizedMessage);
        }

        return self::tryAction(
            static fn () => $group_user->update(['role_id' => $role_id]),
            __('Role updated'),
            __('Failed to update role')
        );
    }

    public static function deleteUserGroup(GroupUser $group_user): ActionResult
    {
        if (Gate::denies('manage_users', $group_user->group)) {
            return ActionResult::error(self::$unauthorizedMessage);
        }

        return self::tryAction(
            static fn () => $group_user->delete(),
            __('User removed from group'),
            __('Failed to remove user from group')
        );
    }
}
