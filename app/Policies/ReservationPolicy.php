<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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

    public function edit(?User $user, Reservation $reservation, ?string $token = null): bool
    {
        if ($reservation->start_time->isPast()) {
            return $user?->canPerform('manage_old', 'reservation') ?? false;
        }

        if (Hash::check($token ?? request()->query('token'), $reservation->token)) {
            return true;
        }
        if ($user === null) return false;

        return $this->canManageReservation($user, $reservation->toarray());
    }

    public function update(?User $user, array $updated_reservation, Reservation $old_reservation, ?string $token = null): bool
    {
        if ($old_reservation->start_time->isPast()) {

            return $user?->canPerform('manage_old', 'reservation') ?? false;
        }

        if (Hash::check($token ?? request()->query('token'), $old_reservation->token)) {
            return true;
        }
        if ($user === null) return false;

        return $this->canManageReservation($user, $updated_reservation)
            && $this->canManageReservation($user, $old_reservation->toArray());
    }

    public function delete(?User $user, Reservation $reservation, ?string $token = null): bool
    {
        if ($reservation->start_time->isPast()) {
            return $user?->canPerform('manage_old', 'reservation') ?? false;
        }
        if (Hash::check($token ?? request()->query('token'), $reservation->token)) {
            return true;
        }
        if ($user === null) return false;

        return $this->canManageReservation($user, $reservation->toArray());
    }

    private function canManageReservation(?User $user, array $reservation): bool
    {
        // Guest
        if ($user === null) {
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

}
