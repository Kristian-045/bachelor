<?php

use App\Data\SettingType;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Carbon\Carbon;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(SettingService::class);
    $this->service->forgetCache();
    $this->admin = $this->userWithPermissions('manage_setting_global');
});

afterEach(function () {
    $this->service->forgetCache();
});

function makeSetting(string $key, mixed $value, SettingType $type): Setting
{
    return Setting::factory()->create([
        'key' => $key,
        'value' => $value,
        'value_type' => $type,
    ]);
}

describe('SettingService - update', function () {
    // Auth
    it('prevents unauthenticated user from updating setting', function () {
        makeSetting('some_key', 'value', SettingType::STRING);

        $result = $this->service->update('some_key', 'new_value');

        expect($result->isError())->toBeTrue();
    });

    it('prevents user without permission from updating setting', function () {
        $user = User::factory()->create();
        actingAs($user);
        makeSetting('some_key', 'value', SettingType::STRING);

        $result = $this->service->update('some_key', 'new_value');

        expect($result->isError())->toBeTrue();
    });

    it('returns error when setting key does not exist', function () {
        actingAs($this->admin);

        $result = $this->service->update('non_existent_key', 'value');

        expect($result->isError())->toBeTrue();
    });

    // Type validation
    it('rejects invalid date format', function () {
        actingAs($this->admin);
        makeSetting('date_key', '2026-01-01', SettingType::DATE);

        $result = $this->service->update('date_key', 'not-a-date');

        expect($result->isError())->toBeTrue();
    });

    it('rejects non-numeric value for int setting', function () {
        actingAs($this->admin);
        makeSetting('int_key', '10', SettingType::INT);

        $result = $this->service->update('int_key', 'not-a-number');

        expect($result->isError())->toBeTrue();
    });

    it('rejects invalid boolean value', function () {
        actingAs($this->admin);
        makeSetting('bool_key', '1', SettingType::BOOL);

        $result = $this->service->update('bool_key', 'yes');

        expect($result->isError())->toBeTrue();
    });

    // Successful updates
    it('updates string setting', function () {
        actingAs($this->admin);
        makeSetting('string_key', 'old', SettingType::STRING);

        $result = $this->service->update('string_key', 'new_value');

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseHas('settings', ['key' => 'string_key', 'value' => 'new_value']);
    });

    it('updates int setting and stores as string', function () {
        actingAs($this->admin);
        makeSetting('int_key', '5', SettingType::INT);

        $this->service->update('int_key', 42);

        assertDatabaseHas('settings', ['key' => 'int_key', 'value' => '42']);
    });

    it('updates bool setting and stores true as 1', function () {
        actingAs($this->admin);
        makeSetting('bool_key', '0', SettingType::BOOL);

        $this->service->update('bool_key', true);

        assertDatabaseHas('settings', ['key' => 'bool_key', 'value' => '1']);
    });

    it('updates bool setting and stores false as 0', function () {
        actingAs($this->admin);
        makeSetting('bool_key', '1', SettingType::BOOL);

        $this->service->update('bool_key', false);

        assertDatabaseHas('settings', ['key' => 'bool_key', 'value' => '0']);
    });

    it('updates date setting and stores in Y-m-d format', function () {
        actingAs($this->admin);
        makeSetting('date_key', '2026-01-01', SettingType::DATE);

        $this->service->update('date_key', '2026-06-15');

        assertDatabaseHas('settings', ['key' => 'date_key', 'value' => '2026-06-15']);
    });

    it('accepts DateTimeInterface for date setting', function () {
        actingAs($this->admin);
        makeSetting('date_key', '2026-01-01', SettingType::DATE);

        $this->service->update('date_key', Carbon::parse('2026-06-15'));

        assertDatabaseHas('settings', ['key' => 'date_key', 'value' => '2026-06-15']);
    });

    // Cache invalidation
    it('invalidates cache after update', function () {
        actingAs($this->admin);
        makeSetting('string_key', 'old', SettingType::STRING);
        $this->service->all(); // populate cache

        $this->service->update('string_key', 'new_value');

        expect($this->service->get('string_key'))->toBe('new_value');
    });
});
