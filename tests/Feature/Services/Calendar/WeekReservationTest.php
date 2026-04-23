<?php

use App\Data\ReservationType;
use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\CalendarService;
use Carbon\Carbon;
use Carbon\Constants\UnitValue;

beforeEach(function () {
    $this->sportField = SportField::factory()->create();
    $this->today = Carbon::today();
    Carbon::setTestNow($this->today);
});

afterEach(function () {
    Carbon::setTestNow();
});

describe('CalendarService - weekReservation', function () {

    it('returns 7 days starting from monday', function () {
        $service = new CalendarService(sport_fields: [$this->sportField->id]);

        $result = $service->getWeekReservations();

        expect($result)->toHaveCount(7);

        $firstDay = collect($result)->first();
        expect($firstDay['full_date']->dayOfWeek)->toBe(UnitValue::MONDAY);
    });

    it('marks today as active', function () {
        $service = new CalendarService(sport_fields: [$this->sportField->id]);

        $result = $service->getWeekReservations();

        $todayFormatted = $this->today->format('j.n');

        if (isset($result[$todayFormatted])) {
            expect($result[$todayFormatted]['active'])->toBeTrue();
        }

        collect($result)
            ->except($todayFormatted)
            ->each(fn ($day) => expect($day['active'])->toBeFalse());
    });

    it('includes reservations for the sport field in the correct day', function () {
        $monday = Carbon::today()->startOfWeek(UnitValue::MONDAY);

        $reservation = Reservation::factory()->forSportFields([$this->sportField->id])->create([
            'start_time' => $monday->copy()->setTime(10, 0),
            'end_time' => $monday->copy()->setTime(11, 0),
        ]);

        $service = new CalendarService(
            sport_fields: [$this->sportField->id],
            selected_date: $monday,
        );

        $result = $service->getWeekReservations();
        $dayKey = $monday->format('j.n');

        expect($result[$dayKey]['reservations'])->toHaveCount(1)
            ->and($result[$dayKey]['reservations']->first()->id)->toBe($reservation->id);
    });

    it('excludes reservations outside the week', function () {
        $monday = Carbon::today()->startOfWeek(UnitValue::MONDAY);

        Reservation::factory()->forSportFields([$this->sportField->id])->create([
            'start_time' => $monday->copy()->subWeek()->setTime(10, 0),
            'end_time' => $monday->copy()->subWeek()->setTime(11, 0),
        ]);

        $service = new CalendarService(
            sport_fields: [$this->sportField->id],
            selected_date: $monday,
        );

        $result = $service->getWeekReservations();

        $totalReservations = collect($result)->sum(fn ($day) => count($day['reservations']));
        expect($totalReservations)->toBe(0);
    });

    it('excludes unavailability reservations when multiple sport fields given', function () {
        $anotherSportField = SportField::factory()->create();
        $monday = Carbon::today()->startOfWeek(UnitValue::MONDAY);

        Reservation::factory()->forSportFields([$this->sportField->id])->create([
            'start_time' => $monday->copy()->setTime(10, 0),
            'end_time' => $monday->copy()->setTime(11, 0),
            'type' => ReservationType::Unavailability,
        ]);

        $service = new CalendarService(
            sport_fields: [$this->sportField->id, $anotherSportField->id],
            selected_date: $monday,
        );

        $result = $service->getWeekReservations();

        $totalReservations = collect($result)->sum(fn ($day) => count($day['reservations']));
        expect($totalReservations)->toBe(0);
    });

    it('includes unavailability reservations when single sport field given', function () {
        $monday = Carbon::today()->startOfWeek(UnitValue::MONDAY);

        Reservation::factory()->forSportFields([$this->sportField->id])->create([
            'start_time' => $monday->copy()->setTime(10, 0),
            'end_time' => $monday->copy()->setTime(11, 0),
            'type' => ReservationType::Unavailability,
        ]);

        $service = new CalendarService(
            sport_fields: [$this->sportField->id],
            selected_date: $monday,
        );

        $result = $service->getWeekReservations();

        $totalReservations = collect($result)->sum(fn ($day) => count($day['reservations']));
        expect($totalReservations)->toBe(1);
    });

    it('loads attendee pivot for authenticated user', function () {

        $user = User::factory()->create();
        $this->actingAs($user);

        $monday = Carbon::today()->startOfWeek(UnitValue::MONDAY);

        $reservation = Reservation::factory()
            ->forSportFields([$this->sportField->id])
            ->capacity()
            ->create([
                'start_time' => $monday->copy()->setTime(10, 0),
                'end_time' => $monday->copy()->setTime(11, 0),
            ]);
        $capacity_reservation = CapacityReservation::factory()
            ->forReservation($reservation)
            ->create();

        // attach the authenticated user as attendee
        $capacity_reservation->attendees()->attach($user->id);

        $service = new CalendarService(
            sport_fields: [$this->sportField->id],
            selected_date: $monday,
        );

        $result = $service->getWeekReservations();

        $dayKey = $monday->format('j.n');

        expect($result[$dayKey]['reservations'])->toHaveCount(1);
    });
});
