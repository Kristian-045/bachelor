<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Events\GroupMember\GroupMemberDeleted;
use App\Events\GroupMember\GroupMembersAdded;
use App\Events\GroupMember\GroupMemberUpdated;
use App\Models\Group;
use App\Models\GroupUser;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class GroupUserService extends BaseService
{
    public function attachUsers(Group $group, array $users_ids): ActionResult
    {
        if (Gate::denies('manage_users', $group)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $data = ['user_ids' => $users_ids];
        $validator = Validator::make($data, [
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id',
        ]);

        if (empty($users_ids)) {
            return ActionResult::warning(__('toast.no_users_provided'));
        }
        if ($validator->fails()) {
            return ActionResult::error(__('toast.failed_to_attach_users'), $validator->errors()->toArray());
        }

        $default_role_id = $group->roles()->where('default', true)->first()?->id;
        if (!$default_role_id) {
            return ActionResult::error(__('toast.no_default_role_configured'));
        }

        $users = collect($users_ids)
            ->mapWithKeys(fn($id) => [$id => ['role_id' => $default_role_id]])
            ->toArray();

        return self::tryAction(
            static function () use ($group, $users) {
                $results = $group->users()->syncWithoutDetaching($users);
                if (!empty($results['attached'])) {
                    $attachedUsers = collect($users)->only($results['attached'])->toArray();
                    event(new GroupMembersAdded($group, $attachedUsers));
                }
            },
            __('toast.users_added_to_group'),
            __('toast.failed_to_attach_users')
        );
    }

    public function updateRole(GroupUser $group_user, int $role_id): ActionResult
    {
        if (Gate::denies('manage_users', $group_user->group)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        if (
            $group_user->group
                ->roles()
                ->whereKey($role_id)
                ->doesntExist()
        ) {
            return ActionResult::error(__('toast.invalid_role'));
        }

        return self::tryAction(
            static function () use ($group_user, $role_id) {
                $group_user->update(['role_id' => $role_id]);
                event(new GroupMemberUpdated($group_user));
            },
            __('toast.role_updated'),
            __('toast.failed_to_update_role')
        );
    }

    public function destroyUserGroup(GroupUser $group_user): ActionResult
    {
        if (Gate::denies('manage_users', $group_user->group) &&
            $group_user->user_id !== auth()->id()) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        return self::tryAction(
            static function () use ($group_user) {
                $group_user_array = $group_user->toArray();
                $group_user->delete();
                event(new GroupMemberDeleted($group_user_array));
            },
            __('toast.user_removed_from_group'),
            __('toast.failed_to_remove_user_from_group')
        );
    }
}
