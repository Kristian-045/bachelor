<?php

use App\Models\Group;
use App\Models\User;
use App\Models\Role;
use App\Models\GroupUser;

describe('GroupUserController - index', function () {
    it('allows authorized user to list group members', function () {
        $group = Group::factory()->create();
        $admin = $this->userWithPermissions('manage_group_user_group', $group);
        
        $user1 = User::factory()->create(['name' => 'Alice']);
        $user2 = User::factory()->create(['name' => 'Bob']);
        
        $role = Role::factory()->create(['group_id' => $group->id]);
        $group->users()->attach($user1, ['role_id' => $role->id]);
        $group->users()->attach($user2, ['role_id' => $role->id]);

        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/v1/groups/{$group->id}/members");

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data'); // Admin + Alice + Bob
    });
});

describe('GroupUserController - store', function () {
    it('allows authorized user to add members to group', function () {
        $group = Group::factory()->create();
        $admin = $this->userWithPermissions('manage_group_user_group', $group);
        $user = User::factory()->create();
        
        // Ensure default role exists
        Role::factory()->create(['group_id' => $group->id, 'default' => true]);

        $response = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/groups/{$group->id}/members", [
            'user_ids' => [$user->id],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $user->id,
        ]);
    });

    it('prevents user from adding members without permission', function () {
        $group = Group::factory()->create();
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/groups/{$group->id}/members", [
            'user_ids' => [$otherUser->id],
        ]);

        $response->assertStatus(403);
    });
});

describe('GroupUserController - update', function () {
    it('allows authorized user to update member role', function () {
        $group = Group::factory()->create();
        $admin = $this->userWithPermissions('manage_group_user_group', $group);
        
        $user = User::factory()->create();
        $oldRole = Role::factory()->create(['group_id' => $group->id]);
        $newRole = Role::factory()->create(['group_id' => $group->id]);
        
        $group->users()->attach($user, ['role_id' => $oldRole->id]);
        $groupUser = GroupUser::where('group_id', $group->id)->where('user_id', $user->id)->first();

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/groups/{$group->id}/members/{$groupUser->id}", [
            'role_id' => $newRole->id,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('group_user', [
            'id' => $groupUser->id,
            'role_id' => $newRole->id,
        ]);
    });
});

describe('GroupUserController - destroy', function () {
    it('allows authorized user to remove member from group', function () {
        $group = Group::factory()->create();
        $admin = $this->userWithPermissions('manage_group_user_group', $group);
        
        $user = User::factory()->create();
        $role = Role::factory()->create(['group_id' => $group->id]);
        $group->users()->attach($user, ['role_id' => $role->id]);
        $groupUser = GroupUser::where('group_id', $group->id)->where('user_id', $user->id)->first();

        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/groups/{$group->id}/members/{$groupUser->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('group_user', [
            'id' => $groupUser->id,
        ]);
    });
});
