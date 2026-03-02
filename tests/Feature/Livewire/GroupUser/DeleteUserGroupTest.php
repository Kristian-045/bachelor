<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use App\Models\User;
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

it('deletes group user and dispatches event', function () {
    actingAs($this->admin);

    Livewire::test('components.manage-users.delete-user-group',
        ['groupUser' => $this->groupUser])
        ->call('deleteUserGroup')
        ->assertDispatched('user-group-refresh');

    $this->assertDatabaseMissing('group_user', [
        'id' => $this->groupUser->id
    ]);
});
