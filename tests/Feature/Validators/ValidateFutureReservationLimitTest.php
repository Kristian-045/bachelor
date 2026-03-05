<?php

use App\Data\SettingType;
use App\Http\Requests\Validators\ValidateFutureReservationLimit;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use function Pest\Laravel\actingAs;

function makeFutureLimitValidator(array $data): \Illuminate\Validation\Validator
{
    $validator = Validator::make($data, []);
    $validator->after(new ValidateFutureReservationLimit());
    return $validator;
}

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

beforeEach(function () {
    setDayLimit(30);
    Carbon::setTestNow(Carbon::parse('2026-01-01 12:00:00'));
});

afterEach(function () {
    Carbon::setTestNow();
    SettingService::forgetCache();
});

// Passing cases
it('passes when reservation is within the future limit', function () {
    $start = Carbon::now()->addDays(15)->setTime(10, 0);

    $validator = makeFutureLimitValidator(['start_time' => $start]);

    expect($validator->fails())->toBeFalse();
});

it('passes when reservation is on exactly the last allowed day', function () {
    $start = Carbon::now()->addDays(30)->setTime(10, 0);

    $validator = makeFutureLimitValidator(['start_time' => $start]);

    expect($validator->fails())->toBeFalse();
});

// Failing cases
it('fails when reservation exceeds the future limit', function () {
    $start = Carbon::now()->addDays(31)->setTime(10, 0);

    $validator = makeFutureLimitValidator(['start_time' => $start]);

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('date'))->toBeTrue();
});

// Respects dynamic setting value
it('uses the setting value to determine the limit', function () {
    setDayLimit(7);
    $start = Carbon::now()->addDays(8)->setTime(10, 0);

    $validator = makeFutureLimitValidator(['start_time' => $start]);

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->first('date'))->toContain('7');
});

// Permission bypass
it('bypasses validation for user with unlimited_future_reservation_global permission', function () {
    $user = $this->userWithPermissions('unlimited_future_reservation_global');
    actingAs($user);

    $start = Carbon::now()->addDays(365)->setTime(10, 0);

    $validator = makeFutureLimitValidator(['start_time' => $start]);

    expect($validator->fails())->toBeFalse();
});

it('does not bypass validation for user without the permission', function () {
    $user = User::factory()->create();
    actingAs($user);

    $start = Carbon::now()->addDays(31)->setTime(10, 0);

    $validator = makeFutureLimitValidator(['start_time' => $start]);

    expect($validator->fails())->toBeTrue();
});
