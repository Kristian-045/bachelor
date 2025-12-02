<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use Gate;
use Illuminate\Support\Facades\DB;

class RoleService extends BaseService
{
    public static function createDefaultRolesForGroup(Group $group): void
    {
        $default_roles = [
            [
                'name' => 'Administrátor',
                'default' => false,
                'attach_user' => true,
                'permissions' => Permission::scope('group')->pluck('id'),
            ],
            [
                'name' => 'Člen',
                'default' => true,
                'attach_user' => false,
                'permissions' => [],
            ],
        ];

        foreach ($default_roles as $role_data) {
            $role = $group->roles()->create([
                'name' => $role_data['name'],
                'default' => $role_data['default'],
            ]);
            $role->permissions()->attach($role_data['permissions']);
            if ($role_data['attach_user'] && auth()->user()) {
                $role->users()->attach(auth()->user()->id, ['group_id' => $group->id]);
            }
        }
    }

    public static function create(array $data, array $permissions_ids): ActionResult
    {
        if (Gate::denies('manage_roles', Group::findOrFail($data['group_id'])) ||
            self::checkAttachPermissions($permissions_ids)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($data, $permissions_ids) {
                DB::transaction(function () use ($data, $permissions_ids) {
                    if ($data['default']) {
                        Role::where('default', true)->update(['default' => false]);
                    }
                    Role::create($data)->permissions()->sync($permissions_ids);
                });
            },
            [
                'message' => __('toast.role_created_successfully'),
                'redirect' => route('group.view', $data['group_id']),
            ],
            __('toast.failed_to_create_role')
        );
    }

    public static function update(Role $role, array $data, array $permissions_ids): ActionResult
    {
        if (Gate::denies('manage_roles', $role->group) ||
            self::checkAttachPermissions($permissions_ids)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryAction(
            static function () use ($role, $data, $permissions_ids) {
                DB::transaction(function () use ($role, $data, $permissions_ids) {
                    if ($data['default']) {
                        Role::where('default', true)->update(['default' => false]);
                    }
                    if (!$data['default'] && $role['default']) {
                        $data['default'] = true; // default cannot be unset
                    }
                    $role->update($data);
                    $role->permissions()->sync($permissions_ids);
                });
            },
            [
                'message' => __('toast.role_updated_successfully'),
                'redirect' => route('group.view', $role->group->id),
            ],
            __('toast.failed_to_update_role')
        );
    }

    public static function checkAttachPermissions(array $permissions_id): bool
    {
        $user_global_permissions = auth()->user()->getGlobalPermission_ids();
        return Permission::whereIn('id', $permissions_id)
            ->where('scope', 'global')
            ->whereNotIn('id', $user_global_permissions)
            ->exists();
    }

    public static function delete(Role $role): ActionResult
    {
        if (Gate::denies('manage_roles', $role->group)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        if ($role->default){
            return ActionResult::warning(__('toast.warning_default_role'));
        }

        return self::tryAction(
            static fn() => $role->delete(),
            [
                'message' => __('toast.role_deleted_successfully'),
                'redirect' => route('group.view', $role['group_id']),
            ],
            __('toast.failed_to_delete_role')
        );
    }

}
