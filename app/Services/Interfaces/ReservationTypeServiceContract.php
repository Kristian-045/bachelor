<?php

namespace App\Services\Interfaces;

use App\Models\Reservation;
use App\Models\ReservationTemplate;

interface ReservationTypeServiceContract
{
    /**
     * Called after main reservation is created
     */
    public function create(Reservation|ReservationTemplate $reservation, array $typeData): void;

    /**
     * Called after main reservation is updated
     */
    public function update(Reservation|ReservationTemplate $reservation, array $typeData): void;

    /**
     * Called before or after reservation delete
     */
    public function delete(Reservation|ReservationTemplate $reservation): void;
}
