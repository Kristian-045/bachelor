<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use Gate;

class RoleService extends BaseService
{

    public function store(array $data, array $permissions_ids): ActionResult
    {
        if (Gate::denies('manage_roles', Group::findOrFail($data['group_id']))
            //todo only for now 
//            ||
//            $this->canManageGlobalRoles($permissions_ids)
        ) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static function () use ($data, $permissions_ids) {
                if ($data['default']) {
                    Role::where('default', true)->update(['default' => false]);
                }
                $role = Role::create($data);
                $role->permissions()->sync($permissions_ids);
                return $role;
            },
            __('toast.role_created_successfully'),
            __('toast.failed_to_create_role')
        );
    }

    public function update(Role $role, array $data, array $permissions_ids): ActionResult
    {
        if (Gate::denies('manage_roles', $role->group)
//            || $this->canManageGlobalRoles($permissions_ids)
) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        return self::tryTransactionalAction(
            static function () use ($role, $data, $permissions_ids) {
                if ($data['default']) {
                    Role::where('default', true)->update(['default' => false]);
                }
                if (!$data['default'] && $role['default']) {
                    $data['default'] = true; // default cannot be unset
                }
                $role->update($data);
                $role->permissions()->sync($permissions_ids);
                return $role;
            },
            __('toast.role_updated_successfully'),
            __('toast.failed_to_update_role')
        );
    }

    public function destroy(Role $role): ActionResult
    {
        if (Gate::denies('manage_roles', $role->group)) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        if ($role->default) {
            return ActionResult::warning(__('toast.warning_default_role'));
        }

        return self::tryAction(
            static fn() => $role->delete(),
            __('toast.role_deleted_successfully'),
            __('toast.failed_to_delete_role')
        );
    }

      //todo test / maybe rewrite so it is also in policy
    public function canManageGlobalRoles(array $permissions_id): bool
    {
        $is_attaching_global = Permission::whereIn('id', $permissions_id)
            ->where('scope', 'global')
            ->exists();
        if ($is_attaching_global) {
            return auth()->user()->canPerform('manage_global', 'permission');
        }
        return true;
    }

    public function createDefaultRolesForGroup(Group $group): void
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
}
