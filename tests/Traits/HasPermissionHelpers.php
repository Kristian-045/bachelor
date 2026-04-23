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
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        $permissionCodes = is_array($permissionCodes) ? $permissionCodes : [$permissionCodes];

        // Create a single group for this user
        $group = Group::factory()->create();

        $role = Role::factory()->forGroup($group)->create();
        foreach ($permissionCodes as $code) {
            $permission = Permission::where('code', $code)->firstOrFail();
            $role->permissions()->attach($permission);
        }

        $user->groups()->attach($group, ['role_id' => $role->id]);

        $user->unsetRelation('groups');
        $user->unsetRelation('roles');

        return $user;
    }
}
