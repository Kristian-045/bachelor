<?php

namespace App\Services;

use App\Models\Group;
use App\Models\Permission;

class RoleService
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
                'name' => 'Member',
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
