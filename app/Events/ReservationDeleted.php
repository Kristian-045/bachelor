<?php

namespace App\Events;

use App\Models\Reservation;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationDeleted
{
    use Dispatchable, SerializesModels;

    public array $reservation;

    public function __construct(array $reservation)
    {
        dd($reservation);
        $this->reservation = $reservation;
    }

}
