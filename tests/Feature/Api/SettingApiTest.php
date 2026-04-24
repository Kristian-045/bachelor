<?php

use App\Models\Setting;
use App\Models\User;

test('authorized user can list settings', function () {
    Setting::factory()->create(['key' => 'test_setting', 'value' => 'test_value', 'value_type' => 'string']);
    $admin = $this->userWithGlobalPermissions('manage_setting_global');

    $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/settings');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['key', 'value', 'value_type']
            ]
        ]);
});

test('unauthorized user cannot list settings', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/settings');

    $response->assertStatus(403);
});

test('authorized user can update a setting', function () {
    $setting = Setting::factory()->create(['key' => 'test_setting', 'value' => 'old_value', 'value_type' => 'string']);
    $admin = $this->userWithGlobalPermissions('manage_setting_global');

    $response = $this->actingAs($admin, 'sanctum')->putJson('/api/v1/settings', [
        'key' => 'test_setting',
        'value' => 'new_value'
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('message', __('toast.setting_updated_successfully'));

    $this->assertDatabaseHas('settings', [
        'key' => 'test_setting',
        'value' => 'new_value'
    ]);
});

test('unauthorized user cannot update a setting', function () {
    $setting = Setting::factory()->create(['key' => 'test_setting', 'value' => 'old_value', 'value_type' => 'string']);
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')->putJson('/api/v1/settings', [
        'key' => 'test_setting',
        'value' => 'new_value'
    ]);

    $response->assertStatus(403);
});
