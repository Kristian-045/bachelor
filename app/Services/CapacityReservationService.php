<?php

namespace App\Services;

use App\Models\Reservation;
use App\Services\Interfaces\ReservationTypeServiceContract;

class CapacityReservationService implements ReservationTypeServiceContract
{

    public function create(Reservation $reservation, array $typeData): void
    {
        $reservation->capacity()->create($typeData);
    }

    public function update(Reservation $reservation, array $typeData): void
    {
        $reservation->capacity()->update($typeData);
    }

    public function delete(Reservation $reservation): void
    {
        //todo implements email
    }
}
