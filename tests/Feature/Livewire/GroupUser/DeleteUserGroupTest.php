<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use App\Models\User;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $group = Group::factory()->create();
    $role = Role::factory()->for($group)->create(['default' => true]);
    $user = User::factory()->create();

    $this->groupUser = GroupUser::factory()
        ->for($group)
        ->for($user)
        ->for($role)
        ->create();

    $this->admin = $this->userWithPermissions('manage_group_user_global');
});

describe('GroupUserDelete - delete', function () {
    it('deletes group user and dispatches event', function () {
        actingAs($this->admin);

        Volt::test('components.group.manage-users', ['group' => $this->groupUser->group])
            ->call('deleteUserGroup', $this->groupUser->id)
            ->assertDispatched('user-group-refresh');

        $this->assertDatabaseMissing('group_user', [
            'id' => $this->groupUser->id,
        ]);
    });
});
