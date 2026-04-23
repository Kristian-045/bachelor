<?php

namespace App\Listeners\Reservation;

use App\Events\Reservation\ReservationCreated;
use App\Mail\Reservation\ReservationCreatedMail;
use App\Mail\Reservation\VerifyGuestReservationMail;
use App\Models\Group;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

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
        $plain_token = $event->plain_token ?? null;

        $reservation = $event->reservation;
        $reservation->loadMissing(['reserver', 'sportField']);
        $reserver = $reservation->reserver;

        // If it's a guest reservation and not verified, send verification mail instead
        if ($reserver instanceof Guest && $reservation->verified_at === null) {
            Mail::to($reserver->email)->send(new VerifyGuestReservationMail($reservation));

            return;
        }

        if ($reserver instanceof Guest or $reserver instanceof User) {
            Mail::to($reserver->email)->send(new ReservationCreatedMail($reservation, $plain_token));
        }
        if ($reserver instanceof Group) {
            foreach ($reserver->users as $user) {
                Mail::to($user->email)->send(new ReservationCreatedMail($reservation, $plain_token));
            }
        }
    }
}
