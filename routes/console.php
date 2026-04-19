<?php

use App\Jobs\GenerateTemplateReservationsJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(GenerateTemplateReservationsJob::class)
    ->dailyAt('00:00');

Schedule::command('app:cleanup-unverified-reservations')
    ->everyMinute();
