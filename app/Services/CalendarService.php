<?php

namespace App\Services;

use App\Queries\ReservationQuery;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class CalendarService
{

    // todo fix now working only for 2 cols for 3 column is wrong index is ok
    public function __construct(
        private readonly ?array  $reservers = null,
        private readonly ?string $reserver_type = null,
        private readonly ?int    $reserver_id = null,
        private readonly ?int    $sport_field_id = null,
        private ?Carbon          $selected_date = null,
    )
    {
        $this->selected_date ??= Carbon::today();
    }

    public function getWeekReservations($resolve_overlapping = true): array
    {
        $start = $this->selected_date->copy()->startOfWeek(CarbonInterface::MONDAY);
        $end = $start->copy()->addDays(7);
        $reservations = (new ReservationQuery())->query([
            'filter' => [
                'reservers' => $this->reservers,
                'sport_field_id' => $this->sport_field_id,
                'start_time' => '>' . $start,
                'end_time' => '<' . $end,
            ],
        ])->orderBy('start_time')
            ->with('reserver')
            ->get()
            ->groupBy(fn($r) => $r->start_time->format('j.n'));

        $data = [];
        $date = $start->copy();
        for ($i = 0; $i < 7; $i++) {
            $formatted = $date->format('j.n');
            $data[$formatted] = [
                'date' => $formatted,
                'full_date' => $date->copy(),
                'day_name' => $date->isoFormat('ddd'),
                'active' => $date->isToday(),
                'reservations' => $reservations[$formatted] ?? [],
            ];
            $date->addDay();
        }

        if ($resolve_overlapping) {
            $data = $this->resolveOverlappingWeekReservation($data);
        }
        return $data;
    }

    public function resolveOverlappingWeekReservation($week_reservations): array
    {
        foreach ($week_reservations as $day_reservations) {
            $last_end_time = null;
            $columns = 1;
            $column_index = 0;
            $reservations = $day_reservations['reservations'];
            foreach ($reservations as $index => $reservation) {
                $start_time = Carbon::parse($reservation['start_time']);

                if ($last_end_time && $last_end_time->greaterThan($start_time)) {
                    //overlap
                    $columns++;
                    $column_index++;
                    $reservations->get($index - 1)->column_count = $columns;
                } else {
                    $columns = 1;
                    $column_index = 0;
                }
                $reservations->get($index)->column_count = $columns;
                $reservations->get($index)->column_index = $column_index;

                $last_end_time = $last_end_time
                    ? $last_end_time->max(Carbon::parse($reservation['end_time']))
                    : Carbon::parse($reservation['end_time']);
            }
        }
        return $week_reservations;
    }
}
