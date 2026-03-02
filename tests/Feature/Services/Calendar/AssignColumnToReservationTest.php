<?php

use App\Models\Reservation;
use App\Models\SportField;
use App\Services\CalendarService;
use Carbon\Carbon;

beforeEach(function () {
    $this->sportField = SportField::factory()->create();
    $this->today = Carbon::today();
    Carbon::setTestNow($this->today);
});

afterEach(function () {
    Carbon::setTestNow();
});

describe('CalendarService - assignColumnToReservation', function (){

    it('assigns column index 0 to single reservation', function () {
        $reservations = collect([
            Reservation::factory()->make([
                'start_time' => '2024-01-01 10:00:00',
                'end_time' => '2024-01-01 11:00:00',
            ]),
        ]);

        $service = new CalendarService();
        $service->assignColumnToReservation($reservations);

        expect($reservations->first()->column_index)->toBe(0)
            ->and($reservations->first()->column_count)->toBe(1);
    });

    it('assigns different columns to overlapping reservations', function () {
        $reservations = collect([
            Reservation::factory()->make(['start_time' => '2024-01-01 10:00:00', 'end_time' => '2024-01-01 12:00:00']),
            Reservation::factory()->make(['start_time' => '2024-01-01 10:30:00', 'end_time' => '2024-01-01 11:30:00']),
        ]);

        $service = new CalendarService();
        $service->assignColumnToReservation($reservations);

        expect($reservations->get(0)->column_index)->toBe(0)
            ->and($reservations->get(1)->column_index)->toBe(1);
    });

    it('assigns same column to non-overlapping reservations', function () {
        $reservations = collect([
            Reservation::factory()->make(['start_time' => '2024-01-01 10:00:00', 'end_time' => '2024-01-01 11:00:00']),
            Reservation::factory()->make(['start_time' => '2024-01-01 11:00:00', 'end_time' => '2024-01-01 12:00:00']),
        ]);

        $service = new CalendarService();
        $service->assignColumnToReservation($reservations);

        expect($reservations->get(0)->column_index)->toBe(0)
            ->and($reservations->get(1)->column_index)->toBe(0);
    });

    it('assigns correct column count to overlapping group', function () {
        $reservations = collect([
            Reservation::factory()->make(['start_time' => '2024-01-01 10:00:00', 'end_time' => '2024-01-01 12:00:00']),
            Reservation::factory()->make(['start_time' => '2024-01-01 10:30:00', 'end_time' => '2024-01-01 11:30:00']),
            Reservation::factory()->make(['start_time' => '2024-01-01 10:45:00', 'end_time' => '2024-01-01 11:15:00']),
        ]);

        $service = new CalendarService();
        $service->assignColumnToReservation($reservations);

        expect($reservations->get(0)->column_count)->toBe(3)
            ->and($reservations->get(1)->column_count)->toBe(3)
            ->and($reservations->get(2)->column_count)->toBe(3);
    });

    it('resets column count after non overlapping group', function () {
        $reservations = collect([
            Reservation::factory()->make(['start_time' => '2024-01-01 10:00:00', 'end_time' => '2024-01-01 11:00:00']),
            Reservation::factory()->make(['start_time' => '2024-01-01 10:30:00', 'end_time' => '2024-01-01 11:30:00']),
            Reservation::factory()->make(['start_time' => '2024-01-01 12:00:00', 'end_time' => '2024-01-01 13:00:00']),
        ]);

        $service = new CalendarService();
        $service->assignColumnToReservation($reservations);

        expect($reservations->get(0)->column_count)->toBe(2)
            ->and($reservations->get(1)->column_count)->toBe(2)
            ->and($reservations->get(2)->column_count)->toBe(1)
            ->and($reservations->get(2)->column_index)->toBe(0);
    });

});
