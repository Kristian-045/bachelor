<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Services\Interfaces\ReservationTypeServiceContract;
use Illuminate\Support\Arr;

class UnavailabilityService implements ReservationTypeServiceContract
{
    public function store(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->unavailability()->create(Arr::only($typeData, ['reason']));
    }

    public function update(Reservation|ReservationTemplate $reservation, array $typeData): void
    {
        $reservation->unavailability()->update(Arr::only($typeData, ['reason']));
    }

    public function destroy(Reservation|ReservationTemplate $reservation): void {}
}
