<?php

use App\Data\SettingType;
use App\Models\Permission;
use App\Models\Setting;
use App\Services\SettingService;

function setDayLimit(int $days): void
{
    Setting::updateOrCreate(
        ['key' => 'reservation_user_days'],
        [
            'key' => 'reservation_user_days',
            'value' => $days,
            'value_type' => SettingType::INT,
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
