<?php

namespace App\Jobs;

use App\Models\ReservationTemplate;
use App\Services\ReservationGeneratorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateTemplateReservationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300; // 5 minutes timeout

    public int $tries = 3; // Retry 3 times on failure

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Starting template reservation generation');

        $genDays = app(\App\Services\SettingService::class)->get('reservation_gen_days', 60);
        $maxGenerateDate = now()->addDays($genDays);

        // Get templates that need generation
        $templates = ReservationTemplate::query()
            ->where(function ($query) use ($maxGenerateDate) {
                $query->whereNull('generated_until_date') // Never generated
                    ->orWhereColumn('generated_until_date', '<', 'until_date') // Not fully generated
                    ->orWhere(function ($q) use ($maxGenerateDate) {
                        $q->whereNull('until_date')
                            ->whereDate('generated_until_date', '<', $maxGenerateDate->toDateString());
                    });
            })
            ->get();

        $totalGenerated = 0;
        $totalOverlaps = 0;
        $errors = [];

        foreach ($templates as $template) {
            try {
                $service = app(ReservationGeneratorService::class);
                $result = $service->generate($template);

                $totalGenerated += $result->data['generated'] ?? 0;
                $totalOverlaps += $result->data['overlaps'] ?? 0;

                Log::info("Generated reservations for template {$template->id}", [
                    'template_id' => $template->id,
                    'generated' => $result->data['generated'] ?? 0,
                    'overlaps' => $result->data['overlaps'] ?? 0,
                ]);

            } catch (\Throwable $e) {
                $errors[] = [
                    'template_id' => $template->id,
                    'error' => $e->getMessage(),
                ];

                Log::error("Failed to generate reservations for template {$template->id}", [
                    'template_id' => $template->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        Log::info('Completed template reservation generation', [
            'templates_processed' => $templates->count(),
            'total_generated' => $totalGenerated,
            'total_overlaps' => $totalOverlaps,
            'errors' => count($errors),
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Template reservation generation job failed', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
