<?php

use App\Data\SettingType;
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
    SettingService::forgetCache();
}
