<?php

namespace App\Http\Controllers\Reservation;

use App\Events\Reservation\ReservationCreated;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VerifyGuestReservationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Reservation $reservation)
    {
        if (!$request->hasValidSignature()) {
            abort(403, __('Verification link expired or invalid.'));
        }

        if ($reservation->verified_at === null) {
            $plain_token = Str::random(64);
            $reservation->update([
                'verified_at' => now(),
                'token' => Hash::make($plain_token),
            ]);

            // Dispatch standard events (which sends the manage link)
            event(new ReservationCreated($reservation, $plain_token));
        } else {
            return redirect()->route('reservation.view', ['reservation' => $reservation])
                ->with('warning', __('Reservation already verified.'));
        }

        return redirect()->route('reservation.view', [
            'reservation' => $reservation,
            'token' => $plain_token
        ])->with('success', __('Reservation successfully verified!'));
    }
}
