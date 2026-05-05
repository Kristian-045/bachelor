<?php

use App\Models\Reservation;
use App\Models\SportField;
use Carbon\Carbon;

describe('Reservation - calculateCost', function () {
    it('it calculates reservation cost correctly for full hours', function () {
        $sportField = SportField::factory()->create(['hourly_rate' => 10.00]);
        $start = Carbon::parse('2024-01-01 10:00:00');
        $end = Carbon::parse('2024-01-01 12:00:00'); // 2 hours

        $cost = Reservation::calculateCost($sportField->id, $start, $end);

        expect($cost)->toBe(20.00);
    });

    it('it calculates reservation cost correctly for partial hours', function () {
        $sportField = SportField::factory()->create(['hourly_rate' => 10.00]);
        $start = Carbon::parse('2024-01-01 10:00:00');
        $end = Carbon::parse('2024-01-01 11:30:00'); // 1.5 hours

        $cost = Reservation::calculateCost($sportField->id, $start, $end);

        expect($cost)->toBe(15.00);
    });

    it('it rounds reservation cost to two decimal places', function () {
        $sportField = SportField::factory()->create(['hourly_rate' => 10.00]);
        $start = Carbon::parse('2024-01-01 10:00:00');
        $end = Carbon::parse('2024-01-01 10:20:00'); // 1/3 of an hour = 3.333...

        $cost = Reservation::calculateCost($sportField->id, $start, $end);

        expect($cost)->toBe(3.33);
    });

    it('it returns zero if sport field does not exist', function () {
        $start = Carbon::parse('2024-01-01 10:00:00');
        $end = Carbon::parse('2024-01-01 11:00:00');

        $cost = Reservation::calculateCost(999, $start, $end);

        expect($cost)->toBe(0.00);
    });

    it('returns zero if sport field has no hourly rate', function () {
        $sportField = SportField::factory()->create(['hourly_rate' => null]);
        $start = Carbon::parse('2024-01-01 10:00:00');
        $end = Carbon::parse('2024-01-01 11:00:00');

        $cost = Reservation::calculateCost($sportField->id, $start, $end);

        expect($cost)->toBe(0.00);
    });
});
