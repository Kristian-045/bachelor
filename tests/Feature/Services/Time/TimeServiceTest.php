<?php

use App\Services\TimeService;

beforeEach(function () {
    // Set config for testing
    config([
        'reservation.start_time_hour' => 8,
        'reservation.end_time_hour' => 12,
    ]);
});

it('returns correct time options', function () {
    $options = TimeService::getTimeOptions();

    expect($options)->toBeArray()
        ->and($options[0]['id'])->toBe('08:00')
        ->and($options[1]['id'])->toBe('08:30')
        ->and($options[count($options) - 1]['id'])->toBe('12:00')
        ->and(count($options))->toBe((12 - 8) * 2 + 1);
});

it('returns correct minutes options', function () {
    $minutes = TimeService::getMinutesOptions();

    expect($minutes)->toBeArray()
        ->and($minutes[0])->toBe(['id' => 30, 'name' => '00:30'])
        ->and($minutes[1])->toBe(['id' => 60, 'name' => '01:00'])
        ->and($minutes[2])->toBe(['id' => 90, 'name' => '01:30'])
        ->and($minutes[count($minutes) - 1]['name'])->toBe('11:30')
        ->and(count($minutes))->toBe(23);
    // Total count should be 23: (1 initial + 11*2)
});
