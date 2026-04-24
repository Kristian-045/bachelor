<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

test('authorized user can list roles in a group', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    
    Role::factory()->count(3)->create(['group_id' => $group->id]);

    $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/groups/{$group->id}/roles");

    $response->assertStatus(200)
        ->assertJsonCount(4, 'data'); // 3 factory roles + 1 role from userWithPermissions
});

test('authorized user can list roles in a group with permissions', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $role = Role::factory()->create(['group_id' => $group->id]);
    $permission = Permission::where('scope', 'group')->first();
    $role->permissions()->attach($permission);

    $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/groups/{$group->id}/roles");

    $response->assertStatus(200);
    
    $roles = collect($response->json('data'));
    $roleData = $roles->firstWhere('id', $role->id);
    
    expect($roleData)->toHaveKey('permissions');
    expect($roleData['permissions'])->not->toBeEmpty();
    expect($roleData['permissions'][0]['id'])->toBe($permission->id);
});

test('unauthorized user cannot list roles in a group', function () {
    $group = Group::factory()->create(['is_public' => false]);
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/groups/{$group->id}/roles");

    $response->assertStatus(403);
});

test('authorized user can create a role', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $permission = Permission::where('scope', 'group')->first();

    $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/groups/{$group->id}/roles", [
        'group_id' => $group->id,
        'name' => 'New Role',
        'description' => 'Role Description',
        'default' => false,
        'permission_ids' => [$permission->id],
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'New Role')
        ->assertJsonPath('message', __('toast.role_created_successfully'));

    $this->assertDatabaseHas('roles', [
        'group_id' => $group->id,
        'name' => 'New Role',
    ]);
});

test('authorized user can update a role', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $role = Role::factory()->create(['group_id' => $group->id]);
    $permission = Permission::where('scope', 'group')->first();

    $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/groups/{$group->id}/roles/{$role->id}", [
        'group_id' => $group->id,
        'name' => 'Updated Role',
        'permission_ids' => [$permission->id],
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('data.name', 'Updated Role')
        ->assertJsonPath('message', __('toast.role_updated_successfully'));

    $this->assertDatabaseHas('roles', [
        'id' => $role->id,
        'name' => 'Updated Role',
    ]);
});

test('cannot update a role from another group', function () {
    $group = Group::factory()->create();
    $otherGroup = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $role = Role::factory()->create(['group_id' => $otherGroup->id]);

    $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/groups/{$group->id}/roles/{$role->id}", [
        'group_id' => $group->id,
        'name' => 'Updated Role',
        'permission_ids' => [],
    ]);

    $response->assertStatus(404)
        ->assertJsonPath('message', 'Role does not belong to this group.');
});

test('authorized user can delete a role', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $role = Role::factory()->create(['group_id' => $group->id, 'default' => false]);

    $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/groups/{$group->id}/roles/{$role->id}");

    $response->assertStatus(200)
        ->assertJsonPath('message', __('toast.role_deleted_successfully'));

    $this->assertDatabaseMissing('roles', ['id' => $role->id]);
});

test('cannot create a role with duplicate name in same group', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    Role::factory()->create(['group_id' => $group->id, 'name' => 'Existing Role']);

    $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/groups/{$group->id}/roles", [
        'group_id' => $group->id,
        'name' => 'Existing Role',
        'permission_ids' => [],
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name']);
});

test('can create a role with same name in different groups', function () {
    $group1 = Group::factory()->create();
    $group2 = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group1);
    Role::factory()->create(['group_id' => $group2->id, 'name' => 'Same Name']);

    $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/groups/{$group1->id}/roles", [
        'group_id' => $group1->id,
        'name' => 'Same Name',
        'permission_ids' => [],
    ]);

    $response->assertStatus(201);
});

test('cannot delete a role from another group', function () {
    $group = Group::factory()->create();
    $otherGroup = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $role = Role::factory()->create(['group_id' => $otherGroup->id]);

    $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/groups/{$group->id}/roles/{$role->id}");

    $response->assertStatus(404)
        ->assertJsonPath('message', 'Role does not belong to this group.');
});

test('can update permissions of a role', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $role = Role::factory()->create(['group_id' => $group->id]);
    $permission1 = Permission::where('scope', 'group')->where('code', '!=', 'manage_role_group')->first();
    $permission2 = Permission::where('scope', 'group')->where('id', '!=', $permission1->id)->where('code', '!=', 'manage_role_group')->first();

    $role->permissions()->sync([$permission1->id]);

    $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/groups/{$group->id}/roles/{$role->id}", [
        'group_id' => $group->id,
        'name' => $role->name,
        'permission_ids' => [$permission2->id],
    ]);

    $response->assertStatus(200);
    $this->assertDatabaseHas('permission_role', [
        'role_id' => $role->id,
        'permission_id' => $permission2->id,
    ]);
    $this->assertDatabaseMissing('permission_role', [
        'role_id' => $role->id,
        'permission_id' => $permission1->id,
    ]);
});

test('cannot delete a default role', function () {
    $group = Group::factory()->create();
    $user = $this->userWithPermissions('manage_role_group', $group);
    $role = Role::factory()->create(['group_id' => $group->id, 'default' => true]);

    $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/groups/{$group->id}/roles/{$role->id}");

    $response->assertStatus(422)
        ->assertJsonPath('message', __('toast.warning_default_role'));
    
    $this->assertDatabaseHas('roles', ['id' => $role->id]);
});
