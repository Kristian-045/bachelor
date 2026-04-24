<?php

use App\Models\User;

test('authorized user can restore a user', function () {
    $userToRestore = User::factory()->create();
    $userToRestore->delete();
    $admin = $this->userWithGlobalPermissions('manage_user_global');

    $response = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/users/{$userToRestore->id}/restore");

    $response->assertStatus(200)
        ->assertJsonPath('message', __('toast.user_restored_successfully'));

    $this->assertNotSoftDeleted('users', ['id' => $userToRestore->id]);
});
