<?php

use App\Models\User;

describe('UserController - index', function () {
    it('allows authorized user to list users', function () {
        User::factory()->count(3)->create();
        $admin = $this->userWithGlobalPermissions('manage_user_global');

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/users');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email']
                ],
                'links',
                'meta'
            ]);
    });

    it('prevents unauthorized user from listing users', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/users');

        $response->assertStatus(403);
    });
});

describe('UserController - show', function () {
    it('allows authorized user to view a user', function () {
        $user = User::factory()->create();
        $admin = $this->userWithGlobalPermissions('view_user_global');

        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/v1/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $user->id);
    });

    it('allows user to view their own profile', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $user->id);
    });
});

describe('UserController - update', function () {
    it('allows authorized user to update a user', function () {
        $user = User::factory()->create(['name' => 'Old Name']);
        $admin = $this->userWithGlobalPermissions('manage_user_global');

        $response = $this->actingAs($admin, 'sanctum')->patchJson("/api/v1/users/{$user->id}", [
            'name' => 'New Name',
            'email' => $user->email,
            'phone' => '+420123456789',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', __('toast.profile_updated_successfully'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'phone' => '+420123456789',
        ]);
    });

    it('allows user to update their own profile', function () {
        $user = User::factory()->create(['name' => 'Old Name']);

        $response = $this->actingAs($user, 'sanctum')->patchJson("/api/v1/users/{$user->id}", [
            'name' => 'New Name',
            'email' => $user->email,
            'phone' => '+420123456789',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'phone' => '+420123456789',
        ]);
    });

    it('allows user to partially update their profile', function () {
        $user = User::factory()->create([
            'name' => 'Original Name',
            'phone' => '+421900000000',
        ]);

        $data = [
            'name' => 'Updated Name',
        ];

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/users/{$user->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'phone' => '+421900000000', // Should remain unchanged
        ]);
    });

    it('allows user to update their password', function () {
        $user = User::factory()->create([
            'password' => \Illuminate\Support\Facades\Hash::make('old-password'),
        ]);

        $data = [
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ];

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/users/{$user->id}", $data);

        $response->assertStatus(200);

        $user->refresh();
        expect(\Illuminate\Support\Facades\Hash::check('new-password-123', $user->password))->toBeTrue();
    });
});

describe('UserController - destroy', function () {
    it('allows authorized user to delete a user', function () {
        $userToDelete = User::factory()->create();
        $admin = $this->userWithGlobalPermissions('manage_user_global');

        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/users/{$userToDelete->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', __('toast.user_deleted_successfully'));

        $this->assertSoftDeleted('users', ['id' => $userToDelete->id]);
    });

    it('allows user to delete their own account', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/users/{$user->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('users', ['id' => $user->id]);
    });
});

describe('UserController - restore', function () {
    it('allows authorized user to restore a user', function () {
        $userToRestore = User::factory()->create();
        $userToRestore->delete();
        $admin = $this->userWithGlobalPermissions('manage_user_global');

        $response = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/users/{$userToRestore->id}/restore");

        $response->assertStatus(200)
            ->assertJsonPath('message', __('toast.user_restored_successfully'));

        $this->assertNotSoftDeleted('users', ['id' => $userToRestore->id]);
    });
});

describe('UserController - regenerateCalendarToken', function () {
    it('allows user to regenerate their calendar token', function () {
        $user = User::factory()->create();
        $oldToken = $user->calendar_token;

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/users/calendar-token/regenerate');

        $response->assertStatus(200);

        $user->refresh();
        expect($user->calendar_token)->not->toBe($oldToken);
    });
});
