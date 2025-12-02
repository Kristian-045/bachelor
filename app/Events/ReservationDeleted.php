<?php

namespace App\Events;

use App\Data\ReservationSnapshot;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationDeleted
{
    use Dispatchable, SerializesModels;


    public function __construct(public ReservationSnapshot $reservation)
    {
    }

}
