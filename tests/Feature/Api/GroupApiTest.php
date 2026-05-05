<?php

use App\Models\Group;
use App\Models\User;
use App\Models\Role;

describe('GroupController - index', function () {
    it('allows anyone to list public groups', function () {
        Group::factory()->create(['name' => 'Public Group', 'is_public' => true]);
        Group::factory()->create(['name' => 'Private Group', 'is_public' => false]);

        $response = $this->getJson('/api/v1/groups');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Public Group');
    });

    it('allows member to see their private group in the list', function () {
        $user = User::factory()->create();
        $publicGroup = Group::factory()->create(['name' => 'Public Group', 'is_public' => true]);
        $privateGroup = Group::factory()->create(['name' => 'Private Group', 'is_public' => false]);
        
        // Create a role for the group to satisfy foreign key constraints
        $role = Role::factory()->create(['group_id' => $privateGroup->id]);
        $privateGroup->users()->attach($user, ['role_id' => $role->id]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/groups');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
        
        $names = collect($response->json('data'))->pluck('name');
        expect($names)->toContain('Public Group')
                     ->toContain('Private Group');
    });

    it('allows admin to see all groups including private ones', function () {
        // userWithGlobalPermissions creates a 'system' group and attaches the user to it
        $admin = $this->userWithGlobalPermissions('view_hidden_group_global');
        Group::factory()->create(['name' => 'Public Group', 'is_public' => true]);
        Group::factory()->create(['name' => 'Private Group', 'is_public' => false]);

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/groups');

        // System group + Public Group + Private Group = 3
        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    });

    it('allows admin to use the trashed filter', function () {
        $admin = $this->userWithGlobalPermissions('view_hidden_group_global');
        $group = Group::factory()->create(['name' => 'Deleted Group']);
        $group->delete();

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/groups?filter[trashed]=only');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Deleted Group');
    });
});

describe('GroupController - store', function () {
    it('allows authorized user to create a group', function () {
        $user = $this->userWithGlobalPermissions('create_group_global');

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/groups', [
            'name' => 'New Group',
            'is_public' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'New Group')
            ->assertJsonPath('message', __('toast.group_created_successfully'));

        $this->assertDatabaseHas('groups', ['name' => 'New Group']);
    });

    it('prevents user from creating a group without permission', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/groups', [
            'name' => 'New Group',
        ]);

        $response->assertStatus(403);
    });
});

describe('GroupController - update', function () {
    it('allows authorized user to update a group', function () {
        $group = Group::factory()->create(['name' => 'Old Name']);
        $user = $this->userWithGlobalPermissions('update_group_global');

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/groups/{$group->id}", [
            'name' => 'Updated Name',
            'is_public' => true,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Name')
            ->assertJsonPath('message', __('toast.group_updated_successfully'));

        $this->assertDatabaseHas('groups', ['id' => $group->id, 'name' => 'Updated Name']);
    });
});

describe('GroupController - destroy', function () {
    it('allows authorized user to delete a group', function () {
        $group = Group::factory()->create();
        $user = $this->userWithGlobalPermissions('delete_group_global');

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/groups/{$group->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', __('toast.group_deleted_successfully'));

        $this->assertSoftDeleted('groups', ['id' => $group->id]);
    });
});

describe('GroupController - restore', function () {
    it('allows authorized user to restore a group', function () {
        $group = Group::factory()->create();
        $group->delete();
        $user = $this->userWithGlobalPermissions('restore_group_global');

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/groups/{$group->id}/restore");

        $response->assertStatus(200)
            ->assertJsonPath('message', __('toast.group_restored_successfully'));

        $this->assertNotSoftDeleted('groups', ['id' => $group->id]);
    });
});
