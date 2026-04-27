<?php

use App\Models\Setting;
use Database\Seeders\SettingSeeder;

describe('Browser test - System Settings', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_setting_global']);
        auth()->login($this->admin);
    });

    it('can update boolean and text settings', function () {
        $this->visit(route('setting.view-all'))
            ->assertSee(__('System settings'))
            ->click('@setting-switch-email_verification_enabled')
            ->assertSee(__('toast.setting_updated_successfully'));

        expect(Setting::where('key', 'email_verification_enabled')->first()->value)->toBe('0');

        $this->visit(route('setting.view-all'))
            ->click('@setting-switch-email_verification_enabled')
            ->assertSee(__('toast.setting_updated_successfully'));

        expect(Setting::where('key', 'email_verification_enabled')->first()->value)->toBe('1');

        // Test Text input
        $this->visit(route('setting.view-all'))
            ->fill('@setting-input-reservation_cancel_window', '45')
            ->click('@setting-button-reservation_cancel_window')
            ->assertSee(__('toast.setting_updated_successfully'));

        expect(Setting::where('key', 'reservation_cancel_window')->first()->value)->toBe('45');
    });
});
