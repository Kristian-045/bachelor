<?php

use App\Models\User;
use Carbon\Carbon;

dataset('reservation template required fields', [
    'title',
    'days_of_week',
    'start_time',
    'end_time',
    'sport_field_id',
    'reserver_id',
    'reserver_type',
    'type',
]);

dataset('reservation template invalid values', [
    'end time before start time' => [fn () => [
        'end_time' => '09:00',
        'start_time' => '10:00',
    ]],
    'from_date in the past' => [fn () => [
        'from_date' => Carbon::yesterday()->toDateString(),
    ]],
    'until_date before from_date' => [fn () => [
        'from_date' => Carbon::tomorrow()->addDays(5)->toDateString(),
        'until_date' => Carbon::tomorrow()->toDateString(),
    ]],
    'days_of_week empty' => [fn () => [
        'days_of_week' => [],
    ]],
    'days_of_week out of range' => [fn () => [
        'days_of_week' => [7],
    ]],
    'reserver does not exist' => [fn () => [
        'reserver_id' => 999999,
        'reserver_type' => User::class,
    ]],
    'sport field does not exist' => [fn () => [
        'sport_field_id' => 99999,
    ]],
    'invalid reserver type' => [fn () => [
        'reserver_type' => 'App\\Models\\InvalidModel',
    ]],
    'invalid reservation type' => [fn () => [
        'type' => 'InvalidType',
    ]],
]);
