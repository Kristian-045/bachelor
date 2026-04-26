<?php

namespace App\Policies;

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use App\Services\SettingService;
use BackedEnum;
use Illuminate\Support\Facades\Hash;

class ReservationPolicy
{
    public function manageAny(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $user->canPerform('manage', 'reservation') ||
            $user->canPerform('manage_old', 'reservation') ||
            $user->canPerformOnAnyGroup('manage', 'reservation');
    }

    public function view(?User $user, Reservation $reservation, ?string $token = null): bool
    {
        if ($reservation->type === ReservationType::Capacity ||
            $reservation->type === ReservationType::Unavailability) {
            return true;
        }

        // for guests
        $resolvedToken = $this->resolveToken($token);

        if ($reservation->type === ReservationType::Normal &&
            $resolvedToken !== null &&
            Hash::check($resolvedToken, $reservation->token)) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        return $this->canManageReservation($user, $reservation->toArray());
    }

    public function create(?User $user, array $reservation = []): bool
    {

        // create reservation with unspecified reserver
        if (empty($reservation) ||
            empty($reservation['reserver_id'] ?? null) ||
            empty($reservation['reserver_type'] ?? null)) {
            return true;
        }
        if ($user === null) {
            return false;
        }

        return $this->canManageReservation($user, $reservation);
    }

    public function store(?User $user, array $reservation = [], bool $for_guest = false): bool
    {
        // Guest reservation
        if ($for_guest === true &&
            $user === null) {

            $reserver_type = $reservation['reserver_type'] ?? null;
            $reservation_type = $reservation['type'] ?? null;

            if ($reservation_type === ReservationType::Normal->value &&
                $reserver_type === Guest::class) {
                return true;
            }
        }

        if (! $this->canManageReservation($user, $reservation)) {
            return false;
        }

        return $this->checkTypePolicy('store', $user, $reservation);
    }

    public function edit(?User $user, Reservation $reservation, ?string $token = null): bool
    {
        if ($reservation->start_time->isPast() &&
            ! $user?->canPerform('manage_old', 'reservation')) {
            return false;
        }

        if (! $this->checkWindow($user, $reservation)) {
            return false;
        }

        // for guests
        $resolvedToken = $this->resolveToken($token);

        if ($reservation->type === ReservationType::Normal &&
            $resolvedToken !== null &&
            Hash::check($resolvedToken, $reservation->token)) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        if (! $this->canManageReservation($user, $reservation->toarray())) {
            return false;
        }

        return $this->checkTypePolicy('edit', $user, $reservation);
    }

    public function update(?User $user, array $updated_reservation, Reservation $old_reservation, ?string $token = null): bool
    {
        $merged_reservation = array_merge($old_reservation->toArray(), $updated_reservation);

        if ($old_reservation->start_time->isPast() &&
            ! $user?->canPerform('manage_old', 'reservation')) {
            return false;
        }

        if (! $this->checkWindow($user, $old_reservation)) {
            return false;
        }

        $typeValue = $merged_reservation['type'] instanceof BackedEnum ? $merged_reservation['type']->value : $merged_reservation['type'];
        $new_type = ReservationType::tryFrom($typeValue);
        if (! $new_type) {
            return true; // invalid type = allow (let validator handle it)
        }
        // for guests
        $resolvedToken = $this->resolveToken($token);

        if ($new_type === ReservationType::Normal &&
            $old_reservation->type === ReservationType::Normal &&
            $resolvedToken !== null &&
            Hash::check($resolvedToken, $old_reservation->token)) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        if (! $this->canManageReservation($user, $merged_reservation) ||
            ! $this->canManageReservation($user, $old_reservation->toArray())) {
            return false;
        }

        return $this->checkTypePolicy('update', $user, $merged_reservation, $old_reservation);
    }

    public function delete(?User $user, Reservation $reservation, ?string $token = null): bool
    {
        if ($reservation->start_time->isPast() &&
            ! $user?->canPerform('manage_old', 'reservation')) {
            return false;
        }

        if (! $this->checkWindow($user, $reservation)) {
            return false;
        }

        // for guests
        $resolvedToken = $this->resolveToken($token);

        if ($reservation->type === ReservationType::Normal &&
            $resolvedToken !== null &&
            Hash::check($resolvedToken, $reservation->token)) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        if (! $this->canManageReservation($user, $reservation->toArray())) {
            return false;
        }

        return $this->checkTypePolicy('delete', $user, $reservation);
    }

    private function checkWindow(?User $user, Reservation $reservation): bool
    {
        // Managers can always bypass the window check
        if ($user?->canPerform('manage', 'reservation') ||
            $user?->canPerform('manage_old', 'reservation')) {
            return true;
        }

        $window = app(SettingService::class)->get('reservation_cancel_window', 30);

        if ($reservation->start_time->isBefore(now()->addMinutes($window))) {
            return false;
        }

        return true;
    }

    /**
     * Resolves the guest token from the request or Referer header for Livewire requests.
     * During Livewire AJAX updates, the original URL query string (containing the token)
     * is lost in the POST request but remains accessible via the Referer header.
     */
    private function resolveToken(?string $token): ?string
    {
        $resolvedToken = $token ?? request()->query('token');

        if (! $resolvedToken && request()->hasHeader('x-livewire') && request()->header('referer')) {
            parse_str(parse_url(request()->header('referer'), PHP_URL_QUERY) ?? '', $query);
            $resolvedToken = $query['token'] ?? null;
        }

        return $resolvedToken;
    }

    /**
     * Checks type-specific policy if reservation has a type.
     */
    private function checkTypePolicy(
        string $action,
        ?User $user,
        Reservation|array $reservation,
        ?Reservation $oldReservation = null): bool
    {
        // Normalize to array if it's a model
        $reservationData = $reservation instanceof Reservation ? $reservation->toArray() : $reservation;

        if (! empty($reservationData['type'])) {
            $typeValue = $reservationData['type'] instanceof BackedEnum ? $reservationData['type']->value : $reservationData['type'];
            $typeEnum = ReservationType::tryFrom($typeValue);
            if (! $typeEnum) {
                return true; // invalid type = allow (let validator handle it)
            }
            if ($policyClass = $typeEnum->policyClass()) {
                $policy = app($policyClass);

                // Call policy method dynamically: create/update/delete/edit
                if (method_exists($policy, $action)) {
                    return $policy->{$action}($user, $reservation, $oldReservation);
                }
            }
        }

        return true; // no type or no policy = allow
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
            $groupId = $reservation['reserver_id'];

            if ($user->canPerform('manage', 'reservation', $groupId)) {
                return true;
            }
        }

        // User can manage their own reservations
        return $reservation['reserver_type'] === User::class
            && $reservation['reserver_id'] == $user->id;
    }
}
