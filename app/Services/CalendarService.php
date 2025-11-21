<?php

namespace App\Services;

use App\Queries\ReservationQuery;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class CalendarService
{

    public function __construct(
        private readonly ?array $reservers = null,
        private readonly ?array $sport_fields = null,
        private ?Carbon         $selected_date = null,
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
                'sport_fields' => $this->sport_fields,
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
            $reservations = $day_reservations['reservations'];
            $reservation_count = count($reservations);
            $columns_end_time = [];
            // start reservation in group of reservations that are next to each other
            $start_reservation_in_group = 0;
            $max_cols = 0;
            foreach ($reservations as $index => $reservation) {
                $start_time = Carbon::parse($reservation['start_time']);

                foreach ($columns_end_time as $col => $end_time) {
                    if ($start_time >= $end_time) {
                        unset($columns_end_time[$col]);
                    }
                }

                if (count($columns_end_time) === 0 || $reservation_count-1 == $index  ) {
                    for ($i = $start_reservation_in_group; $i < $index; $i++) {
                        $reservations->get($i)->column_count = $max_cols;
                    }
                    $max_cols = 1;
                    $start_reservation_in_group = $index;
                }
                $column_index = 0;
                while (isset($columns_end_time[$column_index])) {
                    $column_index++;
                }

                $reservation->column_index = $column_index;
                $columns_end_time[$column_index] = Carbon::parse($reservation['end_time']);

                $max_cols = max($max_cols, $column_index + 1);
                $reservation->column_count = $column_index + 1;
            }
        }

        return $week_reservations;
    }
}
