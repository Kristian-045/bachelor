<?php

use App\Models\GroupUser;
use App\Models\Role;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->admin = $this->userWithPermissions('manage_group_user_global');
});

describe('GroupUserEditRole - render', function () {
    it('initializes selectedRoleId from group user role', function () {
        $groupUser = GroupUser::factory()->create();

        $roles = $groupUser->group->roles;

        Livewire::test('components.manage-users.edit-role-select', [
            'groupUser' => $groupUser,
            'roles' => $roles,
        ])
            ->assertSet('selectedRoleId', $groupUser->role_id);
    });
});

describe('GroupUserEditRole - update', function () {
    it('updates the role of the group user when selectedRoleId changes', function () {
        actingAs($this->admin);

        $groupUser = GroupUser::factory()->create();
        $newRole = Role::factory()->for($groupUser->group)->create();

        Livewire::test('components.manage-users.edit-role-select', [
            'groupUser' => $groupUser, 'roles' => $groupUser->group->roles,
        ])->set('selectedRoleId', $newRole->id)
            ->assertSet('selectedRoleId', $newRole->id);

        $groupUser->refresh();

        expect($groupUser->role_id)->toBe($newRole->id);
    });
});
