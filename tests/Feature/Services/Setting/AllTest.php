<?php

use App\Data\SettingType;
use App\Models\Setting;
use App\Services\SettingService;

beforeEach(function () {
    $this->service = app(SettingService::class);
    $this->service->forgetCache();
});

afterEach(function () {
    $this->service->forgetCache();
});

describe('SettingService - all', function () {
    it('returns all settings keyed by key', function () {
        Setting::factory()->create(['key' => 'test_key', 'value' => 'test_value', 'value_type' => SettingType::STRING]);

        $result = $this->service->all();

        expect($result)->toHaveKey('test_key');
    });

    it('caches the result on subsequent calls', function () {
        Setting::factory()->create(['key' => 'cached_key', 'value' => '1', 'value_type' => SettingType::INT]);

        $this->service->all(); // populate cache
        Setting::where('key', 'cached_key')->delete(); // remove from DB

        $result = $this->service->all(); // should still return from cache

        expect($result)->toHaveKey('cached_key');
    });

    it('returns fresh data after cache is cleared', function () {
        Setting::factory()->create(['key' => 'fresh_key', 'value' => '1', 'value_type' => SettingType::INT]);
        $this->service->all(); // populate cache

        Setting::where('key', 'fresh_key')->delete();
        $this->service->forgetCache();

        $result = $this->service->all();

        expect($result)->not->toHaveKey('fresh_key');
    });

});
