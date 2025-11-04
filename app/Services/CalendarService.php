<?php

namespace App\Services;

use App\Queries\ReservationQuery;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class CalendarService
{

    public function __construct(
        private readonly ?string $reserver_type = null,
        private readonly ?int    $reserver_id = null,
        private readonly ?int    $sport_field_id = null,
        private ?Carbon          $selected_date = null,
    )
    {
        $this->selected_date ??= Carbon::today();
    }

    public function getWeekReservations(): array
    {
        $start = $this->selected_date->copy()->startOfWeek(CarbonInterface::MONDAY);
        $end = $start->copy()->addDays(7);

        $reservations = (new ReservationQuery())->query([
            'filter' => [
                'reserver_id' => $this->reserver_id,
                'reserver_type' => $this->reserver_type,
                'sport_field_id' => $this->sport_field_id,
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
