<?php

namespace App\Console\Commands;

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DatabaseCleanupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:database-cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Perform daily database maintenance and cleanup of old or unnecessary records.';

    /**
     * Execute the console command.
     */
    public function handle(SettingService $settingService)
    {
        $this->info('Starting database cleanup...');

        $this->cleanupOldReservations($settingService);
        $this->cleanupUnattachedGuests();
        $this->cleanupTrashedModels();

        $this->info('Database cleanup completed successfully.');
    }

    /**
     * Permanently delete reservations older than X months.
     */
    protected function cleanupOldReservations(SettingService $settingService): void
    {
        $months = $settingService->get('cleanup_reservations_months', 12);
        $cutoffDate = now()->subMonths($months);

        $this->comment("Deleting reservations older than {$months} months (before {$cutoffDate->toDateString()})...");

        $count = Reservation::where('end_time', '<', $cutoffDate)->delete();

        $this->info("Deleted {$count} old reservations.");
    }

    /**
     * Permanently delete guests that have no reservations and are older than 1 hour.
     */
    protected function cleanupUnattachedGuests(): void
    {
        $this->comment('Deleting unattached guests older than 1 hour...');

        $count = Guest::withTrashed()
            ->where('created_at', '<', now()->subHour())
            ->whereDoesntHave('reservations')
            ->forceDelete();

        $this->info("Deleted {$count} unattached guests.");
    }

    /**
     * Permanently delete soft-deleted models older than 30 days that have no reservations.
     */
    protected function cleanupTrashedModels(): void
    {
        $cutoffDate = now()->subDays(30);
        $this->comment("Pruning trashed models older than 30 days (before {$cutoffDate->toDateString()})...");

        $models = [
            'Users' => User::class,
            'Groups' => Group::class,
        ];

        foreach ($models as $label => $modelClass) {
            $count = $modelClass::onlyTrashed()
                ->where('deleted_at', '<', $cutoffDate)
                ->whereDoesntHave('reservations')
                ->get()
                ->each(fn ($model) => $model->forceDelete())
                ->count();

            $this->info("Permanently deleted {$count} trashed {$label} with no reservations.");
        }
    }
}
