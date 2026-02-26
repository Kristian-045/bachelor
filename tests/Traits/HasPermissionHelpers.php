<?php

namespace Tests\Traits;

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

trait HasPermissionHelpers
{
    protected function userWithPermissions(string|array $permissionCodes): User
    {
        $user = User::factory()->create();
        $permissionCodes = is_array($permissionCodes) ? $permissionCodes : [$permissionCodes];

        foreach ($permissionCodes as $code) {
            $this->grantManagePermission($user, $code);
        }
        return $user;
    }

    protected function grantManagePermission(User $user, $permissionCode): void
    {
        $permission = Permission::where('code', $permissionCode)->firstOrFail();

        $group = Group::factory()->create();

        $role = Role::factory()->forGroup($group)->create();
        $role->permissions()->attach($permission);

        $user->groups()->attach($group, ['role_id' => $role->id]);

        $user->unsetRelation('groups');
        $user->unsetRelation('roles');
    }

}
