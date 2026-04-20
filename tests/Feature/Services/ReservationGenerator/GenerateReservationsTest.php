<?php

use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationGeneratorService;
use App\Services\SettingService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = app(ReservationGeneratorService::class);
    $this->sportField = SportField::factory()->create();
    $this->user = User::factory()->create();

    //set time to hit add day inside service
    Carbon::setTestNow(Carbon::parse('2026-01-04 22:42:42'));
    setGenDays(15);
});

afterEach(function () {
    Carbon::setTestNow();
    app(SettingService::class)->forgetCache();
});


describe('ReservationGenerator', function () {

    it('generates reservations for allowed days', function () {
        $template = makeTemplate();

        $result = $this->service->generate($template);

        expect($result->isSuccess())->toBeTrue();

        $reservations = Reservation::where('template_id', $template->id)->get();

        expect($reservations)->toHaveCount(7)
            ->and($reservations->pluck('start_time')->map->format('Y-m-d')->toArray())
            ->toEqual([
                '2026-01-05', // Mon
                '2026-01-07', // Wed
                '2026-01-09', // Fri
                '2026-01-12', // Mon
                '2026-01-14', // Wed
                '2026-01-16', // Fri
                '2026-01-19', // Mon
            ]);

    });

    it('creates reservations with correct times', function () {
        $template = makeTemplate([
            'start_time' => '09:00:00',
            'end_time' => '11:00:00'
        ]);

        $this->service->generate($template);

        $reservation = Reservation::first();

        expect($reservation->start_time->format('H:i'))->toBe('09:00')
            ->and($reservation->end_time->format('H:i'))->toBe('11:00');
    });

    it('sets verified_at for generated reservations', function () {
        $template = makeTemplate();

        $this->service->generate($template);

        $reservation = Reservation::first();

        expect($reservation->verified_at)->not->toBeNull()
            ->and($reservation->verified_at->toDateTimeString())->toBe(now()->toDateTimeString());
    });

    it('returns error action result when exception occurs', function () {

        $template = makeTemplate();

        DB::shouldReceive('transaction')
            ->andThrow(new Exception('DB failure'));

        $result = $this->service->generate($template);

        expect($result->isError())->toBeTrue();
    });

    it('handles chunking when generating more than 500 reservations', function () {

        setGenDays(600); // enough days to exceed 500 allowed dates

        $template = makeTemplate([
            'days_of_week' => [1, 2, 3, 4, 5, 6, 0], // every day
            'until_date'=>null,
        ]);

        $result = $this->service->generate($template);

        $count = Reservation::where('template_id', $template->id)->count();

        expect($result->isSuccess())->toBeTrue()
            ->and($count)->toBe(600);
    });

});
