<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\SettingType;
use App\Models\Setting;
use Cache;
use Carbon\Carbon;
use DateTimeInterface;
use Gate;

class SettingService extends BaseService
{
    private const CACHE_KEY = 'settings.all';

    public static function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY,
            static function () {
                return Setting::query()
                    ->pluck('value', 'key')
                    ->toArray();
            });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();
        $value = $all[$key] ?? $default;

        $type = Setting::where('key', $key)->value('value_type');

        return match ($type) {
            SettingType::DATE->value => Carbon::parse($value),
            SettingType::BOOL->value => (bool)$value,
            SettingType::INT->value => (int)$value,
            default => $value,
        };
    }

    public static function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function update(string $key, mixed $value): ActionResult
    {
        if (Gate::denies('update', [Setting::class, $key])) {
            return ActionResult::error(__(self::$unauthorizedMessage));
        }

        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return ActionResult::error('toast.setting_not_found');
        }

        // Validate value based on type
        $type = $setting->value_type;

        $isValid = match ($type) {
            SettingType::DATE => strtotime($value) !== false,
            SettingType::BOOL => is_bool($value) || in_array($value, [0, 1, '0', '1'], true),
            SettingType::INT => is_numeric($value),
            default => true, // string: always valid
        };

        if (!$isValid) {

            $typeMessages = [
                SettingType::DATE->value => __('toast.value_must_be_date'),
                SettingType::BOOL->value => __('toast.value_must_be_boolean'),
                SettingType::INT->value => __('toast.value_must_be_numeric'),
                SettingType::STRING->value => __('toast.value_must_be_string'),
            ];
            $message = $typeMessages[$type->value] ?? __('toast.invalid_setting_value');
            return ActionResult::error($message);
        }

        return self::tryAction(
            static function () use ($value, $type, $setting) {


                // Convert value to string if needed
                $valueToStore = match ($type) {
                    SettingType::DATE => $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value,
                    SettingType::BOOL => $value ? '1' : '0',
                    default => (string)$value,
                };

                $setting->update(['value' => $valueToStore]);

                // Refresh cache
                self::forgetCache();

                return $setting;
            },
            __('toast.setting_updated_successfully'),
            __('toast.failed_to_update_setting'),
        );

    }
}
