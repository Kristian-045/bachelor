<?php

namespace App\Services;

use App\Data\ActionResult;
use App\Data\ReservationStatus;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB;
use JetBrains\PhpStorm\ArrayShape;
use Throwable;

class ReservationGeneratorService
{
    public function generate(ReservationTemplate $template): ActionResult
    {
        try {
            $result = $this->generateReservations($template);

            if ($result['overlaps'] > 0) {
                $message = __('toast.reservations_generated_with_conflicts', [
                    'generated' => $result['generated'],
                    'skipped' => $result['overlaps']
                ]);
                return ActionResult::warning($message, $result);
            }

            $message = __('toast.reservations_generated_successfully', [
                'count' => $result['generated']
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
    #[ArrayShape(['generated' => "int", 'overlaps' => "int"])]
    private function generateReservations(ReservationTemplate $template): array
    {
        $dates = $this->generateDates($template);
        $dates_chunks = array_chunk($dates, 500);

        $totalOverlaps = 0;
        $totalGenerated = 0;

        // Precalculate cost once as it is the same for all generated reservations
        $cost = Reservation::calculateCost(
            $template->sport_field_id,
            $template->start_time,
            $template->end_time
        );

        foreach ($dates_chunks as $date_chunk) {
            DB::transaction(function () use (&$totalGenerated, &$totalOverlaps, $template, $date_chunk, $cost) {
                $data = [];
                $insertTimestamp = now();
                foreach ($date_chunk as $date) {
                    $data[$date] = [
                        'template_id' => $template->id,
                        'sport_field_id' => $template->sport_field_id,
                        'reserver_type' => $template->reserver_type,
                        'reserver_id' => $template->reserver_id,
                        'type' => $template->type,
                        'start_time' => Carbon::parse("$date {$template->start_time->format('H:i:s')}"),
                        'end_time' => Carbon::parse("$date {$template->end_time->format('H:i:s')}"),
                        'status' => ReservationStatus::Confirmed,
                        'total_cost' => $cost,
                        'verified_at' => $insertTimestamp,
                        'created_at' => $insertTimestamp,
                        'updated_at' => $insertTimestamp,
                    ];
                }

                // Lock sport_field
                SportField::lockForUpdate()->find($template->sport_field_id);

                // Find overlapping dates
                $overlapping_dates = Reservation::where('sport_field_id', $template->sport_field_id)
                    ->where(function ($query) use ($data) {
                        foreach ($data as $row) {
                            $query->orWhere(function ($q) use ($row) {
                                $q->where('start_time', '<', $row['end_time'])
                                    ->where('end_time', '>', $row['start_time']);
                            });
                        }
                    })
                    ->pluck('start_time')
                    ->map(fn($t) => Carbon::parse($t)->toDateString())
                    ->unique()
                    ->toArray();
                $totalOverlaps += count($overlapping_dates);

                // Remove overlapping dates
                $valid = array_diff_key($data, array_flip($overlapping_dates));

                if (empty($valid)) {
                    return;
                }

                Reservation::insert($valid);

                $totalGenerated += count($valid);

                $validStartTimes = array_column($valid, 'start_time');
                $reservation_ids = Reservation::where('template_id', $template->id)
                    ->whereIn('start_time', $validStartTimes)
                    ->pluck('id')
                    ->toArray();

                $this->createReservationTypes($template, $reservation_ids);

                $template->update(['generated_until_date' => $date_chunk[count($date_chunk) - 1]]);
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
        if (!$modelClass || !$relation) {
            return;
        }

        $templateExpansion = $template->{$relation};
        if (!$templateExpansion) {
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
        $allowedDays = array_map('intval', $template->days_of_week);

        $startDate = Carbon::now()->setTime(0, 0, 0);

        //add day if reservation would be in past
        if (Carbon::now() > Carbon::parse($template->start_time)) {
            $startDate->addDay();
        }

        if ($template->generated_until_date) {
            $startDate = $startDate->max($template->generated_until_date->copy()->addDay());
        }
        if ($template->from_date) {
            $startDate = $startDate->max($template->from_date);
        }

        $max_generate_date = Carbon::now()->addDays(app(SettingService::class)->get('reservation_gen_days'));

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
