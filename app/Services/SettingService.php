<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\SettingType;
use App\Models\Setting;
use App\Services\Traits\HasServiceCache;
use Cache;
use Carbon\Carbon;
use DateTimeInterface;
use Gate;
use Illuminate\Support\Collection;

class SettingService extends BaseService
{
    use HasServiceCache;

    private const CACHE_KEY = 'settings.all';

    public function all(): Collection
    {
        return $this->remember('all', function () {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                return Setting::query()
                    ->get(['key', 'value', 'value_type'])
                    ->keyBy('key');
            });
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        if (! isset($all[$key])) {
            return $default;
        }

        $setting = $all[$key];
        $value = $setting->value;
        $type = $setting->value_type;

        return match ($type) {
            SettingType::DATE => Carbon::parse($value),
            SettingType::BOOL => (bool) $value,
            SettingType::INT => (int) $value,
            default => $value,
        };
    }

    public function forgetCache(): void
    {
        $this->forgetAll();
        Cache::forget(self::CACHE_KEY);
    }

    public function update(string $key, mixed $value): ActionResult
    {
        if (Gate::denies('update', [Setting::class, $key])) {
            return ActionResult::error(__(self::$unauthorizedMessage), httpCode: 403);
        }

        $setting = Setting::where('key', $key)->first();

        if (! $setting) {
            return ActionResult::error(__('toast.setting_not_found'));
        }

        // Validate value based on type
        $type = $setting->value_type;

        $isValid = match ($type) {
            SettingType::DATE => $value instanceof DateTimeInterface ||
                (is_string($value) && Carbon::hasFormat($value, 'Y-m-d')),
            SettingType::BOOL => is_bool($value) || in_array($value, [0, 1, '0', '1'], true),
            SettingType::INT => is_numeric($value),
            default => true, // string: always valid
        };

        if (! $isValid) {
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
            function () use ($value, $type, $setting) {

                // Convert value to string if needed
                $valueToStore = match ($type) {
                    SettingType::DATE => $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value,
                    SettingType::BOOL => $value ? '1' : '0',
                    default => (string) $value,
                };

                $setting->update(['value' => $valueToStore]);

                // Refresh cache
                $this->forgetCache();

                return $setting;
            },
            __('toast.setting_updated_successfully'),
            __('toast.failed_to_update_setting'),
        );

    }
}
