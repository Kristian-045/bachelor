<?php

use App\Data\ReservationType;
use App\Data\SettingType;
use App\Models\Group;
use App\Models\Guest;
use App\Models\ReservationTemplate;
use App\Models\Setting;
use App\Models\SportField;
use App\Models\User;
use App\Services\SettingService;
use Carbon\Carbon;

function defaultGuestData(array $overrides = []): array
{
    return array_merge(Guest::factory()->make()->toArray(), ['gdpr_agreement' => true], $overrides);
}

function defaultSportFieldData(array $overrides = []): array
{
    return array_merge(SportField::factory()->make()->toArray(), $overrides);
}

function makeStandardSportField(array $overrides = []): SportField
{
    return SportField::factory()->create(array_merge([
        'min_booking_duration' => 60,
        'max_booking_duration' => 120,
        'opening_hours' => array_fill(0, 7, [
            'open' => '08:00',
            'close' => '22:00',
            'closed' => false,
        ]),
    ], $overrides));
}

function defaultGroupData(array $overrides = []): array
{
    return array_merge(Group::factory()->make()->toArray(), $overrides);
}

function validGuestData(array $overrides = []): array
{
    return array_merge([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '123456789',
        'gdpr_agreement' => true,
    ], $overrides);
}

function validGuestReservationData(array $overrides = []): array
{
    return array_merge([
        'date' => test()->start->toDateString(),
        'start_time' => test()->start->format('H:i'),
        'end_time' => test()->end->format('H:i'),
        'sport_field_id' => test()->sportField->id,
        'type' => ReservationType::Normal->value,
    ], $overrides);
}

function validReservationData(array $overrides = []): array
{
    return array_merge([
        'date' => test()->start->toDateString(),
        'start_time' => test()->start->format('H:i'),
        'end_time' => test()->end->format('H:i'),
        'sport_field_id' => test()->sportField->id,
        'type' => ReservationType::Normal->value,
        'reserver_id' => test()->user->id,
        'reserver_type' => User::class,
    ], $overrides);
}

function validCapacityReservationData(array $overrides = []): array
{
    return validReservationData(array_merge([
        'type' => ReservationType::Capacity->value,
        'type_data' => [
            'max_people' => 10,
            'title' => 'Test Event',
            'cost' => 5.00,
        ],
    ], $overrides));
}

function validUnavailabilityData(array $overrides = []): array
{
    return validReservationData(array_merge([
        'type' => ReservationType::Unavailability->value,
        'reserver_id' => test()->group->id,
        'reserver_type' => Group::class,
        'type_data' => ['reason' => 'Maintenance'],
    ], $overrides));
}

// validators
function reservationData(SportField $sportField, Carbon $start, Carbon $end): array
{
    return [
        'sport_field_id' => $sportField->id,
        'start_time' => $start,
        'end_time' => $end,
    ];
}

function openingHoursData(SportField $sportField, Carbon $start, Carbon $end): array
{
    return [
        'sport_field_id' => $sportField->id,
        'start_time' => $start,
        'end_time' => $end,
    ];
}

function durationData(SportField $sportField, Carbon $start, Carbon $end, ReservationType $type = ReservationType::Normal): array
{
    return [
        'sport_field_id' => $sportField->id,
        'start_time' => $start,
        'end_time' => $end,
        'type' => $type,
    ];
}

function setGenDays(int $days): void
{
    Setting::updateOrCreate([
        'key' => 'reservation_gen_days'], [
            'value' => $days,
            'value_type' => SettingType::INT,
        ]);
    app(SettingService::class)->forgetCache();
}

function setUserReservationDays(int $days): void
{
    Setting::updateOrCreate([
        'key' => 'reservation_user_days'], [
            'value' => $days,
            'value_type' => SettingType::INT,
        ]);
    app(SettingService::class)->forgetCache();
}

function toggleGuestVerification(bool $enabled): void
{
    Setting::updateOrCreate([
        'key' => 'guest_email_verification_enabled'], [
            'value' => $enabled,
            'value_type' => SettingType::BOOL,
        ]);
    app(SettingService::class)->forgetCache();
}

function validTemplateData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Test Template',
        'sport_field_id' => test()->sportField->id,
        'reserver_id' => test()->group->id,
        'reserver_type' => Group::class,
        'start_time' => '10:00',
        'end_time' => '12:00',
        'days_of_week' => [1, 3, 5],
        'type' => ReservationType::Normal->value,
        'from_date' => Carbon::tomorrow()->toDateString(),
        'until_date' => Carbon::tomorrow()->addMonth()->toDateString(),
    ], $overrides);
}

function makeTemplate(array $overrides = []): ReservationTemplate
{
    return ReservationTemplate::factory()
        ->forDays([Carbon::MONDAY, Carbon::WEDNESDAY, Carbon::FRIDAY])
        ->withDates('2026-01-05', '2026-01-19')
        ->create(array_merge([
            'sport_field_id' => test()->sportField->id,
            'reserver_type' => User::class,
            'reserver_id' => test()->user->id,
            'type' => ReservationType::Normal,
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
        ], $overrides));
}

function validRoleData(array $overrides = []): array
{
    return array_merge([
        'group_id' => test()->group->id,
        'name' => 'Test Role',
        'description' => 'A test role',
        'default' => false,
        'permission_ids' => [],
    ], $overrides);
}

function validUserData(array $overrides = []): array
{
    return array_merge([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '+421 123 456 789',
    ], $overrides);
}
