<?php

namespace App\Services;

use App\Queries\ReservationQuery;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class ReservationService
{

    public static function getCalendarReservations(
        string|null $reserver_type,
        int|null    $reserver_id,
        int|null    $sport_field_id,
        Carbon      $selected_date): array
    {
        $start = $selected_date->copy()->startOfWeek(CarbonInterface::MONDAY);
        $end = $start->copy()->addDays(7);

        $reservations = (new ReservationQuery())->query([
            'filter' => [
                'reserver_id' => $reserver_id,
                'reserver_type' => $reserver_type,
                'sport_field_id' => $sport_field_id,
                'start_time' => '>' . $start,
                'end_time' => '<' . $end,
            ],
        ])->get()->groupBy(fn($r) => $r->start_time->format('j.n'));

        $data = [];
        $date = $start->copy();
        for ($i = 0; $i < 7; $i++) {
            $formatted = $date->format('j.n');
            $data[$formatted] = [
                'date' => $formatted,
                'day_name' => $date->isoFormat('ddd'),
                'active' => $date->isToday(),
                'reservations' => $reservations[$formatted] ?? [],
            ];
            $date->addDay();
        }

        return $data;
    }
}
