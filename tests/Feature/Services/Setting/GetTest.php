<?php

use App\Data\SettingType;
use App\Models\Setting;
use App\Services\SettingService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = app(SettingService::class);
    $this->service->forgetCache();
});

afterEach(function () {
    $this->service->forgetCache();
});

describe('SettingService - get', function () {
    it('returns default when key does not exist', function () {
        $result = $this->service->get('non_existent_key', 'default_value');

        expect($result)->toBe('default_value');
    });

    it('returns null as default when no default provided', function () {
        $result = $this->service->get('non_existent_key');

        expect($result)->toBeNull();
    });

    it('returns string value as string', function () {
        Setting::factory()->create(['key' => 'string_key', 'value' => 'hello', 'value_type' => SettingType::STRING]);

        expect($this->service->get('string_key'))->toBe('hello');
    });

    it('returns int value cast to int', function () {
        Setting::factory()->create(['key' => 'int_key', 'value' => '42', 'value_type' => SettingType::INT]);

        expect($this->service->get('int_key'))->toBe(42);
    });

    it('returns bool value cast to bool for truthy value', function () {
        Setting::factory()->create(['key' => 'bool_key', 'value' => '1', 'value_type' => SettingType::BOOL]);

        expect($this->service->get('bool_key'))->toBeTrue();
    });

    it('returns bool value cast to bool for falsy value', function () {
        Setting::factory()->create(['key' => 'bool_key', 'value' => '0', 'value_type' => SettingType::BOOL]);

        expect($this->service->get('bool_key'))->toBeFalse();
    });

    it('returns date value as Carbon instance', function () {
        Setting::factory()->create(['key' => 'date_key', 'value' => '2026-06-01', 'value_type' => SettingType::DATE]);

        $result = $this->service->get('date_key');

        expect($result)->toBeInstanceOf(Carbon::class)
            ->and($result->toDateString())->toBe('2026-06-01');
    });
});
