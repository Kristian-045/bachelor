<?php

use App\Data\ReservationType;
use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\Unavailability;
use App\Models\User;
use App\Services\ReservationGeneratorService;
use App\Services\SettingService;
use Carbon\Carbon;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(ReservationGeneratorService::class);
    $this->sportField = makeStandardSportField();
    $this->user = $this->userWithGlobalPermissions('manage_reservation_template_global');

    Carbon::setTestNow(Carbon::parse('2026-01-05')); // Monday
    setGenDays(14);

    actingAs($this->user);
});

afterEach(function () {
    Carbon::setTestNow();
    app(SettingService::class)->forgetCache();
});

describe('ReservationGenerator', function () {

    it('does nothing for normal reservations', function () {

        $template = makeTemplate([
            'type' => ReservationType::Normal,
        ]);

        $this->service->generate($template);

        expect($template->reservations()->count())->toBeGreaterThan(0);
    });

    it('creates capacity reservations for generated reservations', function () {

        $template = makeTemplate([
            'type' => ReservationType::Capacity,
        ]);

        CapacityReservation::factory()->create([
            'reservation_template_id' => $template->id,
            'reservation_id' => null,
            'max_people' => 10,
            'cost' => 20.5,
        ]);

        $this->service->generate($template);

        $reservations = Reservation::where('template_id', $template->id)->get();

        expect($reservations)->not->toBeEmpty();

        foreach ($reservations as $reservation) {
            $capacity = CapacityReservation::where('reservation_id', $reservation->id)->first();

            expect($capacity)->not->toBeNull()
                ->and($capacity->max_people)->toBe(10)
                ->and($capacity->cost)->toBe(20.5);
        }
    });

    it('skips type creation when template expansion does not exist', function () {

        $template = makeTemplate([
            'type' => ReservationType::Capacity,
        ]);

        // Important: do NOT create CapacityReservation for template

        $this->service->generate($template);

        $reservations = Reservation::where('template_id', $template->id)->get();

        expect($reservations)->not->toBeEmpty()
            ->and(
                CapacityReservation::whereIn('reservation_id', $reservations->pluck('id'))->count()
            )->toBe(0);

    });

    it('creates reservations with 0 cost for Unavailability type', function () {

        $template = makeTemplate([
            'type' => ReservationType::Unavailability,
        ]);

        $this->service->generate($template);

        $reservations = Reservation::where('template_id', $template->id)->get();

        expect($reservations)->not->toBeEmpty();

        foreach ($reservations as $reservation) {
            expect($reservation->total_cost)->toEqual(0);
        }
    });

});
