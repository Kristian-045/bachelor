<?php

use App\Data\ReservationType;
use App\Models\Guest;
use App\Models\SportField;
use Carbon\Carbon;

function defaultGuestData(array $overrides = []): array
{
    return array_merge(Guest::factory()->make()->toArray(), $overrides);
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
