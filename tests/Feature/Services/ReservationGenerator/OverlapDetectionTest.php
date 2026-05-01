<?php

use App\Models\Reservation;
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

    it('skips overlapping reservations', function () {

        $template = makeTemplate();

        Reservation::factory()->create([
            'sport_field_id' => $template->sport_field_id,
            'start_time' => '2026-01-05 10:30:00',
            'end_time' => '2026-01-05 11:30:00',
        ]);

        $result = $this->service->generate($template);

        expect($result->isWarning())->toBeTrue();

        $reservations = Reservation::where('template_id', $template->id)->get();

        expect($reservations)->toHaveCount(6);
    });

    it('counts overlaps correctly', function () {

        $template = makeTemplate();

        Reservation::factory()->create([
            'sport_field_id' => $template->sport_field_id,
            'start_time' => '2026-01-05 10:30:00',
            'end_time' => '2026-01-05 11:30:00',
        ]);

        $result = $this->service->generate($template);

        expect($result->data['overlaps'])->toBe(1);
    });

    it('returns early when all generated reservations overlap', function () {

        $template = makeTemplate();

        $dates = collect([
            '2026-01-05',
            '2026-01-07',
            '2026-01-09',
            '2026-01-12',
            '2026-01-14',
            '2026-01-16',
            '2026-01-19',
        ]);

        foreach ($dates as $date) {
            Reservation::factory()->create([
                'sport_field_id' => $template->sport_field_id,
                'start_time' => "$date 10:30:00",
                'end_time' => "$date 11:30:00",
            ]);
        }

        $result = $this->service->generate($template);

        expect($result->data['generated'])->toBe(0)
            ->and($result->data['overlaps'])->toBe(7)
            ->and(
                Reservation::where('template_id', $template->id)->count()
            )->toBe(0);

    });

});
