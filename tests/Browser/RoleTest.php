<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Role', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->user = $this->userWithPermissions('manage_role_group');
        $this->group = $this->user->groups->first();
        auth()->login($this->user);
    });

    it('can create a custom group role', function () {
        $permission = Permission::where('scope', 'group')->where('model', 'reservation')->where('action', 'manage')->first();

        $this->visit(route('group.role.create', $this->group))
            ->assertSee(__('Create role'))
            ->fill('@form_data-name', 'Custom Manager')
            ->fill('@form_data-description', 'A custom manager for reservations')
            ->click('@radio-permission-'.$permission->id)
            ->click(__('Create'))
            ->assertSee(__('toast.role_created_successfully'))
            ->assertPathIs(route('group.view', $this->group, absolute: false))
            ->click(__('Manage roles'))
            ->assertSee('Custom Manager');

        assertDatabaseHas('roles', [
            'group_id' => $this->group->id,
            'name' => 'Custom Manager',
            'description' => 'A custom manager for reservations',
        ]);

        $role = Role::where('name', 'Custom Manager')->where('group_id', $this->group->id)->first();
        expect($role->permissions->pluck('id'))->toContain($permission->id);
    });

    it('can edit a custom group role', function () {
        $role = Role::factory()->forGroup($this->group)->create([
            'name' => 'Editable Role'
        ]);

        $permission = Permission::where('scope', 'group')->where('model', 'reservation')->where('action', 'manage')->first();

        $this->visit(route('group.role.edit', ['group' => $this->group, 'role' => $role]))
            ->assertSee(__('Edit role'))
            ->fill('@form_data-name', 'Updated Role Name')
            ->click('@radio-permission-'.$permission->id)
            ->click('@submit')
            ->assertSee(__('toast.role_updated_successfully'))
            ->assertPathIs(route('group.view', $this->group, absolute: false))
            ->click(__('Manage roles'))
            ->assertSee('Updated Role Name');

        assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'Updated Role Name',
        ]);

        expect($role->fresh()->permissions->pluck('id'))->toContain($permission->id);
    });

    it('can delete a custom group role', function () {
        $role = Role::factory()->forGroup($this->group)->create([
            'name' => 'Role to Delete'
        ]);

        $this->visit(route('group.role.edit', ['group' => $this->group, 'role' => $role]))
            ->click('@delete-role-button')
            ->assertSee(__('Delete role'))
            ->click('@confirm-delete-role-button')
            ->assertSee(__('toast.role_deleted_successfully'))
            ->assertPathIs(route('group.view', $this->group, absolute: false))
            ->click(__('Manage roles'))
            ->assertDontSee('Role to Delete');

        assertDatabaseMissing('roles', [
            'id' => $role->id,
        ]);
    });
});
