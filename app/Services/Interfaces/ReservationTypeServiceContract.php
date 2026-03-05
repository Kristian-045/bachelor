<?php

namespace App\Services\Interfaces;

use App\Models\Reservation;
use App\Models\ReservationTemplate;

interface ReservationTypeServiceContract
{
    /**
     * Called after main reservation is stored
     */
    public function store(Reservation|ReservationTemplate $reservation, array $typeData): void;

    /**
     * Called after main reservation is updated
     */
    public function update(Reservation|ReservationTemplate $reservation, array $typeData): void;

    /**
     * Called before main reservation is deleted
     */
    public function destroy(Reservation|ReservationTemplate $reservation): void;
}
