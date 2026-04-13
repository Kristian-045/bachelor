<?php

namespace App\Listeners\Reservation;

use App\Events\Reservation\ReservationUpdated;
use App\Mail\Reservation\ReservationUpdatedMail;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendReservationUpdatedEmail implements ShouldQueue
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
    public function handle(ReservationUpdated $event): void
    {
        $plain_token = $event->plain_token ?? null;

        $reservation = $event->reservation;
        $reserver = $reservation->reserver;

        if ($reserver instanceof Guest or $reserver instanceof User) {
            Mail::to($reserver->email)->send(new ReservationUpdatedMail($reservation, $plain_token));
        }
        if ($reserver instanceof Group) {
            foreach ($reserver->users as $user) {
                Mail::to($user->email)->send(new ReservationUpdatedMail($reservation, $plain_token));
            }
        }
    }
}
