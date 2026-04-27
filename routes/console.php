<?php

use App\Jobs\GenerateTemplateReservationsJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(GenerateTemplateReservationsJob::class)
    ->dailyAt('00:00');

Schedule::command('app:database-cleanup')
    ->dailyAt('01:00');

Schedule::command('sanctum:prune-expired --hours=24')
    ->dailyAt('01:30');

Schedule::command('auth:clear-resets')
    ->dailyAt('02:00');

Schedule::command('app:cleanup-unverified-reservations')
    ->everyMinute();
