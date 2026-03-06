<?php

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Guest;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;

function defaultGuestData(array $overrides = []): array
{
    return array_merge(Guest::factory()->make()->toArray(), $overrides);
}

function defaultSportFieldData(array $overrides = []): array
{
    return array_merge(SportField::factory()->make()->toArray(), $overrides);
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
