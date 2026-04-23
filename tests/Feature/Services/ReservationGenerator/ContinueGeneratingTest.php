<?php

use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationGeneratorService;
use App\Services\SettingService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = app(ReservationGeneratorService::class);
    $this->sportField = SportField::factory()->create();
    $this->user = User::factory()->create();

    Carbon::setTestNow(Carbon::parse('2026-01-05')); // Monday
    setGenDays(14);
});

afterEach(function () {
    Carbon::setTestNow();
    app(SettingService::class)->forgetCache();
});

describe('ReservationGenerator', function () {

    it('updates generated_until_date', function () {

        $template = makeTemplate();

        $this->service->generate($template);

        $template->refresh();

        expect($template->generated_until_date->format('Y-m-d'))
            ->toBe('2026-01-19');
    });

    it('continues generating after generated_until_date', function () {

        $template = makeTemplate([
            'generated_until_date' => '2026-01-07',
        ]);

        $this->service->generate($template);

        $dates = $template->reservations()
            ->pluck('start_time')
            ->map->format('Y-m-d')
            ->toArray();

        expect($dates)->toContain('2026-01-09');
    });

});
