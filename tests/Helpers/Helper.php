<?php

use App\Data\SettingType;
use App\Models\Permission;
use App\Models\Setting;
use App\Services\SettingService;

function setDayLimit(int $days): void
{
    setSetting('reservation_user_days', $days, SettingType::INT);
}

function setSetting(string $key, mixed $value, SettingType $type = SettingType::STRING): void
{
    Setting::updateOrCreate(
        ['key' => $key],
        [
            'key' => $key,
            'value' => $value,
            'value_type' => $type,
        ]
    );
    app(SettingService::class)->forgetCache();
}

function groupPermissions(): array
{
    return Permission::where('scope', 'group')->pluck('id')->toArray();
}

function globalPermissions(): array
{
    return Permission::where('scope', 'global')->pluck('id')->toArray();
}
