<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Services\Interfaces\ReservationTypeServiceContract;

class UnavailabilityService implements ReservationTypeServiceContract
{

    public function store(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->unavailability()->create($typeData);
    }

    public function update(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->unavailability()->update($typeData);
    }

    public function destroy(Reservation|ReservationTemplate $reservation): void
    {
    }
}
