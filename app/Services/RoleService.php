<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Http\Requests\RoleRequest;
use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use Gate;

class RoleService extends BaseService
{
    public function store(array $data): ActionResult
    {
        $request = (new RoleRequest)->setGroupId($data['group_id'] ?? null);
        $data = self::validateWithRequest($data, $request);
        $permission_ids = $data['permission_ids'];

        $group = Group::findOrFail($data['group_id']);
        if (Gate::denies('manage_roles', [$group, $permission_ids])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        self::validateAfterWithRequest($data, $request);
        unset($data['permission_ids']);

        return self::tryTransactionalAction(
            static function () use ($data, $permission_ids) {
                if (isset($data['default']) && $data['default']) {
                    Role::where('group_id', $data['group_id'])
                        ->where('default', true)
                        ->update(['default' => false]);
                }
                $role = Role::create($data);
                $role->permissions()->sync($permission_ids);

                return $role;
            },
            __('toast.role_created_successfully'),
            __('toast.failed_to_create_role')
        );
    }

    public function update(Role $role, array $data): ActionResult
    {
        $request = (new RoleRequest)
            ->setRoleId($role->id)
            ->setGroupId($role->group_id);

        $data = self::validateWithRequest($data, $request);

        $permission_ids = $data['permission_ids'] ?? null;

        if (Gate::denies('manage_roles', [$role->group, $permission_ids])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        self::validateAfterWithRequest($data, $request);
        unset($data['permission_ids']);

        return self::tryTransactionalAction(
            static function () use ($role, $data, $permission_ids) {
                if (isset($data['default']) && $data['default']) {
                    Role::where('group_id', $role->group_id)
                        ->where('id', '!=', $role->id)
                        ->where('default', true)
                        ->update(['default' => false]);
                }

                if (isset($data['default']) && ! $data['default'] && $role['default']) {
                    $data['default'] = true; // default cannot be unset
                }

                $role->update($data);

                // Only sync if permissions were explicitly provided
                if ($permission_ids !== null) {
                    $role->permissions()->sync($permission_ids);
                }

                return $role;
            },
            __('toast.role_updated_successfully'),
            __('toast.failed_to_update_role')
        );
    }

    public function destroy(Role $role): ActionResult
    {
        if (Gate::denies('manage_roles', $role->group)) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        if ($role->default) {
            return ActionResult::warning(__('toast.warning_default_role'));
        }

        return self::tryAction(
            static function () use ($role) {
                $role->delete();
                return null;
            },
            __('toast.role_deleted_successfully'),
            __('toast.failed_to_delete_role')
        );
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
            $role = $group->roles()->firstOrCreate([
                'name' => $role_data['name'],
            ], [
                'default' => $role_data['default'],
            ]);
            $role->permissions()->sync($role_data['permissions']);
            if ($role_data['attach_user'] && auth()->user()) {
                $role->users()->syncWithoutDetaching([auth()->user()->id => ['group_id' => $group->id]]);
            }
        }
    }
}
