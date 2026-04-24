<?php

use App\Models\Guest;

test('authorized user can restore a guest', function () {
    $guest = Guest::factory()->create();
    $guest->delete();
    $admin = $this->userWithGlobalPermissions('manage_guest_global');

    $response = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/guests/{$guest->id}/restore");

    $response->assertStatus(200)
        ->assertJsonPath('message', __('toast.guest_restored_successfully'));

    $this->assertNotSoftDeleted('guests', ['id' => $guest->id]);
});
