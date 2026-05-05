<?php

use App\Models\Setting;
use App\Models\User;

describe('SettingController - index', function () {
    it('allows authorized user to list settings', function () {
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

    it('prevents unauthorized user from listing settings', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/settings');

        $response->assertStatus(403);
    });
});

describe('SettingController - update', function () {
    it('allows authorized user to update a setting', function () {
        $setting = Setting::factory()->create(['key' => 'test_setting', 'value' => 'old_value', 'value_type' => 'string']);
        $admin = $this->userWithGlobalPermissions('manage_setting_global');

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/settings/{$setting->id}", [
            'value' => 'new_value'
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', __('toast.setting_updated_successfully'));

        $this->assertDatabaseHas('settings', [
            'key' => 'test_setting',
            'value' => 'new_value'
        ]);
    });

    it('prevents unauthorized user from updating a setting', function () {
        $setting = Setting::factory()->create(['key' => 'test_setting', 'value' => 'old_value', 'value_type' => 'string']);
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/v1/settings/{$setting->id}", [
            'value' => 'new_value'
        ]);

        $response->assertStatus(403);
    });
});
