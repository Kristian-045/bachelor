<?php

namespace App\Events\reservation;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationDeleted
{
    use Dispatchable, SerializesModels;


    public function __construct(public array $reservation)
    {
    }

}
