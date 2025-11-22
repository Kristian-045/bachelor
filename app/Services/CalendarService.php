<?php

namespace App\Services;

use App\Models\SportField;
use App\Models\SportFieldUnavailability;
use App\Queries\ReservationQuery;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use function Pest\Laravel\get;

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

        $unavailabilities = $this->getWeekSportFields($start, $end);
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
                'unavailabilities' => $unavailabilities[$formatted] ?? [],
            ];
            $date->addDay();
        }

        if ($resolve_overlapping) {
            $data = $this->resolveOverlappingWeekReservation($data);
        }
        return $data;
    }

    public function getWeekSportFields($start, $end): array
    {
        if (count($this->sport_fields) !== 1) {
            return [];
        }
        $sport_field = SportField::findOrFail($this->sport_fields[0]);
        $unavailabilities = $sport_field->unavailabilities()
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->orderBy('start_time')
            ->get();

        $unavailabilities_in_days = [];
        foreach ($unavailabilities as $unavailability) {
            $start_unavailability = max($unavailability->start_time, $start);
            $end_unavailability = min($unavailability->end_time, $end);

            $current_date = $start_unavailability->copy()->startOfDay();
            while ($current_date->lte($end_unavailability)) {
                $formatted_date = $current_date->format('j.n');

                $unv_start = null;
                $unv_end = null;

                if ($current_date->isSameDay($unavailability->start_time)) {
                    $unv_start = $unavailability->start_time->format('H:i');
                } else {
                    $unv_start = '00:00';
                }
                if ($current_date->isSameDay($unavailability->end_time)) {
                    $unv_end = $unavailability->end_time->format('H:i');
                } else {
                    $unv_end = '23:59';
                }

                $unavailabilities_in_days[$formatted_date][] = [
                    'start' => $unv_start,
                    'end' => $unv_end,
                    'data' => $unavailability
                ];

                $current_date->addDay();
            }
        }
        return $unavailabilities_in_days;
    }

    public function resolveOverlappingWeekReservation($week_reservations): array
    {
        foreach ($week_reservations as $day_reservations) {
            $reservations = $day_reservations['reservations'];
            $this->assignColumnToReservation($reservations);
        }

        return $week_reservations;
    }

    public function assignColumnToReservation($reservations): void
    {
        $columns_end_time = [];
        $start_reservation_in_group = 0;
        $max_cols = 0;
        foreach ($reservations as $index => $reservation) {
            $start_time = Carbon::parse($reservation['start_time']);

            $this->freeAvailableColumns($columns_end_time, $start_time);

            if (count($columns_end_time) === 0) {
                $this->setColumnCount($reservations, $max_cols, $start_reservation_in_group, $index);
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
        $this->setColumnCount($reservations, $max_cols, $start_reservation_in_group, count($reservations));
    }

    private function freeAvailableColumns(&$columns, $start_time): void
    {
        foreach ($columns as $col => $end_time) {
            if ($start_time >= $end_time) {
                unset($columns[$col]);
            }
        }
    }

    private function setColumnCount(&$reservations, $cols, $start, $end): void
    {
        for ($i = $start; $i < $end; $i++) {
            $reservations->get($i)->column_count = $cols;
        }
    }
}
