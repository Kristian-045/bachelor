<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\ReservationType;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB;
use Gate;
use Illuminate\Support\Str;
use JetBrains\PhpStorm\ArrayShape;
use Throwable;

class ReservationGeneratorService
{
    public function generate(ReservationTemplate $template): ActionResult
    {
        $shouldCheckGate = auth()->check() || ! app()->runningInConsole();

        if ($shouldCheckGate && Gate::denies('generate', $template)) {
            return ActionResult::error(__('Unauthorised'), httpCode: 403);
        }

        try {
            $result = $this->generateReservations($template);

            if ($result['overlaps'] > 0) {
                $message = __('toast.reservations_generated_with_conflicts', [
                    'generated' => $result['generated'],
                    'skipped' => $result['overlaps'],
                ]);

                return ActionResult::warning($message, $result, httpCode: 200);
            }

            $message = __('toast.reservations_generated_successfully', [
                'count' => $result['generated'],
            ]);

            return ActionResult::success($message, $result);

        } catch (Throwable $e) {
            report($e);

            return ActionResult::error(__('toast.failed_to_generate_reservations'));
        }
    }

    /**
     * @throws Throwable
     */
    #[ArrayShape(['generated' => 'int', 'overlaps' => 'int'])]
    private function generateReservations(ReservationTemplate $template): array
    {
        $dates = $this->generateDates($template);
        if (empty($dates)) {
            return ['generated' => 0, 'overlaps' => 0];
        }

        $chunks = array_chunk($dates, 500);

        $totalGenerated = 0;
        $totalOverlaps = 0;

        $cost = $template->type === ReservationType::Unavailability
            ? 0
            : Reservation::calculateCost(
                $template->sport_field_id,
                $template->start_time,
                $template->end_time
            );

        foreach ($chunks as $chunk) {
            DB::transaction(function () use (
                $chunk,
                $template,
                $cost,
                &$totalGenerated,
                &$totalOverlaps
            ) {
                $now = now();
                $batchId = (string) Str::uuid();

                $startTimes = [];
                $endTimes = [];

                // Precompute times
                foreach ($chunk as $date) {
                    $startTimes[$date] = Carbon::parse("$date {$template->start_time->format('H:i:s')}");
                    $endTimes[$date] = Carbon::parse("$date {$template->end_time->format('H:i:s')}");
                }

                $chunkStart = reset($startTimes);
                $chunkEnd = end($endTimes);

                // Lock sport field
                SportField::lockForUpdate()->find($template->sport_field_id);

                // Fetch all possible conflicts
                $existing = Reservation::where('sport_field_id', $template->sport_field_id)
                    ->where('start_time', '<', $chunkEnd)
                    ->where('end_time', '>', $chunkStart)
                    ->get(['start_time', 'end_time']);

                // Build time intervals array
                $intervals = $existing->map(fn ($r) => [
                    $r->start_time->timestamp,
                    $r->end_time->timestamp
                ])->all();

                $insertData = [];

                foreach ($chunk as $date) {
                    $start = $startTimes[$date]->timestamp;
                    $end = $endTimes[$date]->timestamp;

                    $overlap = false;

                    foreach ($intervals as [$s, $e]) {
                        if ($start < $e && $end > $s) {
                            $overlap = true;
                            break;
                        }
                    }

                    if ($overlap) {
                        $totalOverlaps++;
                        continue;
                    }

                    $insertData[] = [
                        'template_id' => $template->id,
                        'sport_field_id' => $template->sport_field_id,
                        'reserver_type' => $template->reserver_type,
                        'reserver_id' => $template->reserver_id,
                        'type' => $template->type,
                        'start_time' => $startTimes[$date],
                        'end_time' => $endTimes[$date],
                        'total_cost' => $cost,
                        'batch_id' => $batchId,
                        'verified_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (empty($insertData)) {
                    return;
                }

                Reservation::insert($insertData);

                $totalGenerated += count($insertData);

                $ids = Reservation::where('batch_id', $batchId)
                    ->pluck('id')
                    ->toArray();

                $this->createReservationTypes($template, $ids);

                $template->update([
                    'generated_until_date' => end($chunk)
                ]);
            });
        }

        return [
            'generated' => $totalGenerated,
            'overlaps' => $totalOverlaps,
        ];
    }

    private function createReservationTypes($template, $reservation_ids): void
    {
        $modelClass = $template->type->modelClass();
        $relation = $template->type->relation();

        // If 'Normal' or no model defined
        if (! $modelClass || ! $relation) {
            return;
        }

        $templateExpansion = $template->{$relation};
        if (! $templateExpansion) {
            return;
        }
        $attributes = $templateExpansion->toArray();

        unset($attributes['id'], $attributes['reservation_id'], $attributes['reservation_template_id']);

        $data = [];
        foreach ($reservation_ids as $reservation_id) {
            $data[] =
                array_merge($attributes, [
                    'reservation_id' => $reservation_id,
                    'reservation_template_id' => null,
                ]);
        }

        $modelClass::insert($data);
    }

    private function generateDates(ReservationTemplate $template): array
    {
        // Convert string days to integers
        $allowedDays = array_map('intval', (array) $template->days_of_week);

        $startDate = Carbon::now()->setTime(0, 0, 0);

        // add day if reservation would be in past
        if (Carbon::now() > Carbon::parse($template->start_time)) {
            $startDate->addDay();
        }

        if ($template->generated_until_date) {
            $startDate = $startDate->max($template->generated_until_date->copy()->addDay());
        }
        if ($template->from_date) {
            $startDate = $startDate->max($template->from_date);
        }

        $gen_days = app(SettingService::class)->get('reservation_gen_days', 60);
        $max_generate_date = Carbon::now()->addDays($gen_days);

        $endDate = $template->until_date
            ? Carbon::parse($template->until_date)->min($max_generate_date)
            : $max_generate_date;

        $dates = [];
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            if (in_array($date->dayOfWeek, $allowedDays, true)) {
                $dates[] = $date->format('Y-m-d');
            }
        }

        return $dates;
    }
}
