<?php

use App\Models\Guest;
use App\Models\User;

describe('GuestController - index', function () {
    it('prevents unauthorized user from listing guests', function () {
        $user = User::factory()->create();
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/guests');
        $response->assertStatus(403);
    });

    it('allows authorized user to list guests', function () {
        Guest::factory()->count(3)->create();
        $admin = $this->userWithGlobalPermissions('view_guest_global');

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/guests');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    });
});

describe('GuestController - show', function () {
    it('allows authorized user to view a guest', function () {
        $guest = Guest::factory()->create();
        $admin = $this->userWithGlobalPermissions('view_guest_global');

        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/v1/guests/{$guest->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $guest->id);
    });
});

describe('GuestController - update', function () {
    it('allows authorized user to update a guest', function () {
        $guest = Guest::factory()->create(['name' => 'Old Name']);
        $admin = $this->userWithGlobalPermissions('manage_guest_global');

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/guests/{$guest->id}", [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'phone' => '+421900111222',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'New Name');

        $this->assertDatabaseHas('guests', [
            'id' => $guest->id,
            'name' => 'New Name',
        ]);
    });
});

describe('GuestController - destroy', function () {
    it('allows authorized user to delete a guest', function () {
        $guest = Guest::factory()->create();
        $admin = $this->userWithGlobalPermissions('manage_guest_global');

        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/guests/{$guest->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('guests', ['id' => $guest->id]);
    });
});

describe('GuestController - restore', function () {
    it('allows authorized user to restore a guest', function () {
        $guest = Guest::factory()->create();
        $guest->delete();
        $admin = $this->userWithGlobalPermissions('manage_guest_global');

        $response = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/guests/{$guest->id}/restore");

        $response->assertStatus(200)
            ->assertJsonPath('message', __('toast.guest_restored_successfully'));

        $this->assertNotSoftDeleted('guests', ['id' => $guest->id]);
    });
});
