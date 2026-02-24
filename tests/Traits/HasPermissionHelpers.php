<?php

namespace Tests\Traits;

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

trait HasPermissionHelpers
{
    protected function userWithPermission($permissionCode): User
    {
        $user = User::factory()->create();
        $this->grantManagePermission($user, $permissionCode);
        return $user;
    }

    protected function grantManagePermission(User $user, $permissionCode): void
    {
        $permission = Permission::where('code', $permissionCode)->firstOrFail();

        $role = Role::factory()->create();
        $role->permissions()->attach($permission);

        $group = Group::factory()->create();
        $user->groups()->attach($group, ['role_id' => $role->id]);

        $user->unsetRelation('groups');
        $user->unsetRelation('roles');
    }

}
