<?php

namespace App\Services\Interfaces;

use App\Models\Reservation;

interface ReservationTypeServiceContract
{
    /**
     * Called after main reservation is created
     */
    public function create(Reservation $reservation, array $typeData): void;

    /**
     * Called after main reservation is updated
     */
    public function update(Reservation $reservation, array $typeData): void;

    /**
     * Called before or after reservation delete
     */
    public function delete(Reservation $reservation): void;
}
