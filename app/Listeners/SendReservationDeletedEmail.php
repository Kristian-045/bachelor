<?php

namespace App\Listeners;

use App\Events\ReservationDeleted;
use App\Mail\ReservationDeletedMail;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Mail;

class SendReservationDeletedEmail implements ShouldQueue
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

//        $reservation = $event->reservation;
//        $reserver = $reservation->reserver;
//        $reserver_type = $reservation->reserver_type;

//        if ($reserver_type === Guest::class || $reserver_type=== User::class ) {
//            Mail::to($reserver->email)->send(new ReservationDeletedMail($reservation));
//        }
//        if ($reserver instanceof Group) {
//            todo
//        }
    }
}
