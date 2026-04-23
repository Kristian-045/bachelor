<?php

use App\Models\User;
use Carbon\Carbon;

dataset('reservation required fields', [
    'date',
    'start_time',
    'end_time',
    'sport_field_id',
]);

dataset('reservation invalid values', [
    'end time before start time' => [fn () => [
        'end_time' => test()->start->copy()->subMinutes(30)->format('H:i'),
    ]],
    'date in the past' => [fn () => [
        'date' => Carbon::yesterday()->toDateString(),
        'start_time' => '10:00',
        'end_time' => '11:30',
    ]],
    'sport field does not exist' => [fn () => [
        'sport_field_id' => 99999,
    ]],
    'invalid type' => [fn () => [
        'type' => 'invalid type',
    ]],
    'reserver does not exist' => [fn () => [
        'reserver_id' => 999999,
        'reserver_type' => User::class,
    ]],
]);
