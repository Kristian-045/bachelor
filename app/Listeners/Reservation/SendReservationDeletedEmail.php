<?php

namespace App\Listeners\Reservation;

use App\Events\Reservation\ReservationDeleted;
use App\Mail\Reservation\ReservationDeletedMail;
use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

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
        $reservation = new Reservation();
        $reservation->setRawAttributes($event->reservation);
        
        $reserverClass = $reservation->reserver_type;
        $query = $reserverClass::query();
        if (method_exists($reserverClass, 'withTrashed')) {
            $query->withTrashed();
        }
        $reserver = $query->find($reservation->reserver_id);

        if ($reserver instanceof Guest or $reserver instanceof User) {
            Mail::to($reserver->email)->send(new ReservationDeletedMail($reservation));
        }
        if ($reserver instanceof Group) {
            foreach ($reserver->users as $user) {
                Mail::to($user->email)->send(new ReservationDeletedMail($reservation));
            }
        }
    }
}
