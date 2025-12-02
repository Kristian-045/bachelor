<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use URL;

class ReservationPolicy
{
    public function showCreate(?User $user, array $reservation = []): bool
    {
        // create reservation with unspecified reserver

        if (empty($reservation) ||
            empty($reservation['reserver_id'] ?? null) ||
            empty($reservation['reserver_type'] ?? null)) {
            return true;
        }
        if ($user == null) return false;

        return $this->canManageReservation($user, $reservation);
    }

    public function create(?User $user, array $reservation = []): bool
    {
        // guest can create reservation
        if ($user == null && $reservation['reserver_type'] == Guest::class) return true;

        return $this->canManageReservation($user, $reservation);
    }

    public function edit(User $user, Reservation $reservation): bool
    {
        return $this->canManageReservation($user, $reservation->toarray());
    }

    public function update(?User $user, array $updated_reservation, Reservation $old_reservation): bool
    {
        // todo add for guest update via link
        return $this->canManageReservation($user, $updated_reservation)
            && $this->canManageReservation($user, $old_reservation->toArray());
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $this->canManageReservation($user, $reservation->toArray());
    }

    private function canManageReservation(?User $user, array $reservation): bool
    {
        // Guest
        if ($user === null){
            dd( request('expires'));
            return false;
        }

        // User can manage all reservation
        if ($user->canPerform('manage', 'reservation')) {
            return true;
        }

        // User can manage group reservations
        if ($reservation['reserver_type'] === Group::class) {
            $group = Group::find($reservation['reserver_id']);

            if ($group && $group->exists() && $user->canPerform('manage', 'reservation', $group)) {
                return true;
            }
        }

        // User can manage their own reservations
        if ($reservation['reserver_type'] === User::class
            && $reservation['reserver_id'] === $user->id) {
            return true;
        }

        return false;
    }

    public function temporarySigned(?User $user, Reservation $reservation, array $signature): bool{
        if (!isset($signature['expires']) || !isset($signature['reserver_id'])) {
            return false;
        }
        return URL::hasValidSignature(
            request()->create(
                route('reservation.manage', $reservation) .
                '?expires=' . $signature['expires'] .
                '&signature=' . $signature['signature']
            )
        );
    }
}
