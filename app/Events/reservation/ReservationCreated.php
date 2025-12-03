<?php

namespace App\Events\reservation;

use App\Models\Reservation;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservationCreated
{
    use Dispatchable, SerializesModels;


    public function __construct(public Reservation $reservation, public ?string $plain_token)
    {
    }
}
