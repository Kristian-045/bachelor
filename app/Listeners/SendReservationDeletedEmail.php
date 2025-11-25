<?php

namespace App\Listeners;

use App\Events\ReservationDeleted;
use App\Mail\ReservationCreatedMail;
use App\Mail\ReservationDeletedMail;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Mail;

class SendReservationDeletedEmail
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
    public function handle(ReservationDeleted $event): void
    {
        $reservation = $event->reservation;
        $reserver = $reservation->reserver;
        if ($reserver instanceof Guest or $reserver instanceof User) {
            Mail::to($reserver->email)->send(new ReservationDeletedMail($reservation));
        }
        if ($reserver instanceof Group) {
//            todo
        }
    }
}
