<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Role;
use App\Models\User;
use Livewire\Volt\Volt;

describe('GroupUserManage - render', function () {
    it('returns paginated group users and renders only the first 7', function () {
        $group = Group::factory()->create();
        $roles = Role::factory()->count(3)->create(['group_id' => $group->id]);
        $users = User::factory()->count(10)->create();
        foreach ($users as $index => $user) {
            GroupUser::create([
                'group_id' => $group->id,
                'user_id' => $user->id,
                'role_id' => $roles[$index % $roles->count()]->id,
            ]);
        }

        $sortedUsers = $users->sortBy('name')->values();

        $test = Volt::test('components.group.manage-users', ['group' => $group])
            ->set('manageUsersModal', true);

        foreach ($sortedUsers->take(7) as $user) {
            $test->assertSee($user->name);
        }

        $test->assertDontSee($sortedUsers->get(7)->name);
    });

    it('updates the user list when a refresh event is dispatched', function () {
        $group = Group::factory()->create();
        $role = Role::factory()->create(['group_id' => $group->id]);
        $user1 = User::factory()->create(['name' => 'Initial User']);

        GroupUser::create([
            'group_id' => $group->id,
            'user_id' => $user1->id,
            'role_id' => $role->id,
        ]);

        $component = Volt::test('components.group.manage-users', ['group' => $group])
            ->assertSee('Initial User');

        $user2 = User::factory()->create(['name' => 'Newly Added User']);
        GroupUser::create([
            'group_id' => $group->id,
            'user_id' => $user2->id,
            'role_id' => $role->id,
        ]);

        $component->assertDontSee('Newly Added User');

        $component->dispatch('user-group-refresh')
            ->assertSee('Newly Added User');
    });
});
