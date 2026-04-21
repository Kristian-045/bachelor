<?php

use App\Data\ActionResult;
use App\Data\SettingType;
use App\Models\Permission;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Validation\ValidationException;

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

/**
 * Asserts that the given callback throws a ValidationException with the expected fields.
 *
 * @param callable $callback
 * @param string|array|null $fields
 */
function assertValidationFails(callable $callback, string|array|null $fields = null): void
{
    try {
        $result = $callback();

        if ($result instanceof ActionResult) {
            expect($result->isError())->toBeTrue();
            return;
        }
    } catch (ValidationException $e) {
        if ($fields) {
            foreach ((array)$fields as $field) {
                expect($e->errors())->toHaveKey($field);
            }
        } else {
            expect($e->errors())->not->toBeEmpty();
        }
        return;
    }

    test()->fail('ValidationException or ActionResult error was not thrown');
}
