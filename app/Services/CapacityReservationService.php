<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Services\Interfaces\ReservationTypeServiceContract;

class CapacityReservationService implements ReservationTypeServiceContract
{

    public function create(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->capacity()->create($typeData);
    }

    public function update(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->capacity()->update($typeData);
    }

    public function delete(Reservation|ReservationTemplate $reservation): void
    {
    }
}
