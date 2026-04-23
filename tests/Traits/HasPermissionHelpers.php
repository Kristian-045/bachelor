<?php

namespace Tests\Traits;

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

trait HasPermissionHelpers
{
    protected function userWithPermissions(string|array $permissionCodes, ?Group $group = null, ?User $user = null): User
    {
        $user = $user ?? User::factory()->create([
            'email_verified_at' => now(),
        ]);
        $permissionCodes = is_array($permissionCodes) ? $permissionCodes : [$permissionCodes];

        // Use provided group or create a single group for this user
        $group = $group ?? Group::factory()->create();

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

    protected function userWithGlobalPermissions(string|array $permissionCodes, ?User $user = null): User
    {
        $user = $user ?? User::factory()->create([
            'email_verified_at' => now(),
        ]);
        $permissionCodes = is_array($permissionCodes) ? $permissionCodes : [$permissionCodes];

        // Global role usually in 'system' group, but it can be any role as long as it has global permissions
        $system_group = Group::where('name', 'system')->first();
        if (! $system_group) {
            $system_group = Group::factory()->create(['name' => 'system', 'is_public' => false]);
        }

        $role = Role::factory()->forGroup($system_group)->create();
        foreach ($permissionCodes as $code) {
            $permission = Permission::where('code', $code)->firstOrFail();
            $role->permissions()->attach($permission);
        }

        $user->groups()->attach($system_group, ['role_id' => $role->id]);

        $user->unsetRelation('groups');
        $user->unsetRelation('roles');

        return $user;
    }
}
