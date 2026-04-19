<?php

namespace App\Http\Controllers\Reservation;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationService;

class VerifyGuestReservationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Reservation $reservation)
    {
        $result = app(ReservationService::class)->verifyGuest($reservation);

        return redirect()->route('reservation.view', [
            'reservation' => $reservation,
            'token' => $result->isSuccess() ? $result->data : null
        ])->with('toast-' . $result->status, $result->message);
    }
}
