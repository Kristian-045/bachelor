<?php

namespace App\Console\Commands;

use App\Models\Guest;
use App\Models\Reservation;
use Illuminate\Console\Command;

class CleanupUnverifiedReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cleanup-unverified-reservations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete unverified guest reservations older than 10 minutes.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $timeout = config('reservation.guest_verification_timeout', 10);
        $count = Reservation::where('reserver_type', Guest::class)
            ->whereNull('verified_at')
            ->where('created_at', '<=', now()->subMinutes($timeout))
            ->forceDelete();

        $this->info("Deleted {$count} unverified guest reservations.");
    }
}
