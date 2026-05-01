<?php

use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationGeneratorService;
use App\Services\SettingService;
use Carbon\Carbon;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->service = app(ReservationGeneratorService::class);
    $this->sportField = SportField::factory()->create();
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

    it('respects from_date', function () {

        $template = makeTemplate([
            'from_date' => '2026-01-12',
        ]);

        $this->service->generate($template);

        $dates = Reservation::pluck('start_time')
            ->map->format('Y-m-d')
            ->toArray();

        expect($dates)->toEqual([
            '2026-01-12',
            '2026-01-14',
            '2026-01-16',
            '2026-01-19',
        ]);
    });

    it('respects until_date', function () {

        $template = makeTemplate([
            'until_date' => '2026-01-07',
        ]);

        $this->service->generate($template);

        $dates = Reservation::pluck('start_time')
            ->map->format('Y-m-d')
            ->toArray();

        expect($dates)->toEqual([
            '2026-01-05',
            '2026-01-07',
        ]);

    });
    it('uses max_generate_date when template has no until_date', function () {

        $template = makeTemplate([
            'until_date' => null,
        ]);

        $this->service->generate($template);

        $reservations = $template->reservations()->get();

        expect($reservations)->not->toBeEmpty();

        $lastReservationDate = $reservations
            ->max('start_time')
            ->format('Y-m-d');

        expect($lastReservationDate)->toBe(
            Carbon::now()->addDays(app(SettingService::class)->get('reservation_gen_days'))->format('Y-m-d')
        );
    });

    it('does not generate reservation for today if start time already passed', function () {

        Carbon::setTestNow(Carbon::parse('2026-01-05 12:00:00')); // Monday noon

        $template = makeTemplate([
            'start_time' => '10:00:00',
            'days_of_week' => [1], // Monday only
        ]);

        $this->service->generate($template);

        $dates = Reservation::where('template_id', $template->id)
            ->pluck('start_time')
            ->map->format('Y-m-d')
            ->toArray();

        expect($dates)->not->toContain('2026-01-05');
    });

    it('returns empty generated and overlaps when no dates can be generated', function () {

        $template = makeTemplate([
            'from_date' => '2026-01-05',
            'until_date' => '2026-01-06',
            'days_of_week' => [3], // Wednesday
        ]);

        $result = $this->service->generate($template);

        expect($result->isSuccess())->toBeTrue()
            ->and($result->data['generated'])->toBe(0)
            ->and($result->data['overlaps'])->toBe(0);

        $reservations = Reservation::where('template_id', $template->id)->get();
        expect($reservations)->toBeEmpty();
    });

});
