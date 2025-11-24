<?php

namespace App\Listeners;

use App\Events\ReservationCreated;
use App\Mail\ReservationCreatedMail;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Mail;

class SendReservationCreatedEmail implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ReservationCreated $event): void
    {
        $reservation = $event->reservation;
        $reserver = $reservation->reserver;
        if ($reserver instanceof Guest) {
            Mail::to($reserver->email)->send(new ReservationCreatedMail($reservation));
        }
    }
}
