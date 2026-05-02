<?php

use App\Data\ActionResult;
use App\Jobs\GenerateTemplateReservationsJob;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationGeneratorService;
use App\Services\SettingService;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    $this->sportField = SportField::factory()->create();
    $this->user = User::factory()->create();
    Carbon::setTestNow(Carbon::parse('2026-04-13 00:00:00'));
});

afterEach(function () {
    Carbon::setTestNow();
    app(SettingService::class)->forgetCache();
});

describe('GenerateTemplateReservationsJob', function () {

    it('processes only templates that need generation', function () {
        $newTemplate = makeTemplate([
            'sport_field_id' => SportField::factory()->create()->id,
            'generated_until_date' => null,
            'from_date' => now()->toDateString(),
            'until_date' => now()->addMonth()->toDateString(),
        ]);
        $partialTemplate = makeTemplate([
            'sport_field_id' => SportField::factory()->create()->id,
            'from_date' => now()->toDateString(),
            'until_date' => now()->addMonth()->toDateString(),
            'generated_until_date' => now()->addWeek(),
        ]);
        $fullTemplate = makeTemplate([
            'sport_field_id' => SportField::factory()->create()->id,
            'from_date' => now()->subMonth()->toDateString(),
            'until_date' => now()->addWeek()->toDateString(),
            'generated_until_date' => now()->addWeek(),
        ]);
        $infiniteTemplate = makeTemplate([
            'sport_field_id' => SportField::factory()->create()->id,
            'from_date' => now()->toDateString(),
            'until_date' => null,
            'generated_until_date' => now()->addDays(59), // 1 day before gen_days (60)
        ]);

        (new GenerateTemplateReservationsJob)->handle();

        // Verify templates were updated
        expect($newTemplate->fresh()->generated_until_date)->not->toBeNull()
            ->and($partialTemplate->fresh()->generated_until_date->isAfter(now()->addWeek()))->toBeTrue()
            ->and($fullTemplate->fresh()->generated_until_date->toDateString())->toBe(now()->addWeek()->toDateString())
            ->and($infiniteTemplate->fresh()->generated_until_date->isAfter(now()->addDays(59)))->toBeTrue();
    });

    it('continues processing if one template fails and logs the error', function () {
        $template1 = makeTemplate();
        $template2 = makeTemplate();

        Log::shouldReceive('info')->atLeast()->once();
        Log::shouldReceive('error')
            ->once()
            ->withArgs(fn ($message, $context) => str_contains($message, "Failed to generate reservations for template {$template1->id}")
            );

        $this->mock(ReservationGeneratorService::class, function ($mock) use ($template1, $template2) {
            $mock->shouldReceive('generate')
                ->withArgs(fn ($t) => $t->id === $template1->id)
                ->andThrow(new \Exception('Service Failure'));

            $mock->shouldReceive('generate')
                ->withArgs(fn ($t) => $t->id === $template2->id)
                ->andReturn(ActionResult::success('ok', ['generated' => 1, 'overlaps' => 0]));
        });

        (new GenerateTemplateReservationsJob)->handle();

        // Verification is done by the mock expectations and the fact that it doesn't crash
        expect(true)->toBeTrue();
    });

    it('is scheduled to run daily at midnight', function () {
        $schedule = app(Schedule::class);

        $events = collect($schedule->events());

        $scheduledJob = $events->first(function ($event) {
            return str_contains($event->description ?? '', GenerateTemplateReservationsJob::class)
                || str_contains($event->command ?? '', 'GenerateTemplateReservationsJob')
                || (isset($event->callback) && is_array($event->callback) && str_contains(serialize($event->callback), GenerateTemplateReservationsJob::class));
        });

        expect($scheduledJob)->not->toBeNull()
            ->and($scheduledJob->expression)->toBe('0 0 * * *');
    });

    it('logs error when failed is called', function () {
        $exception = new \Exception('Unexpected error');

        Log::shouldReceive('error')
            ->once()
            ->withArgs(fn ($message, $context) => $message === 'Template reservation generation job failed' &&
                $context['error'] === 'Unexpected error'
            );

        (new GenerateTemplateReservationsJob)->failed($exception);
    });
});
