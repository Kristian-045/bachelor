<?php

namespace App\Data;

use App\Policies\CapacityReservationPolicy;
use App\Policies\ReservationPolicy;
use App\Policies\UnavailabilityPolicy;
use App\Services\CapacityReservationService;
use App\Services\Interfaces\ReservationTypeServiceContract;
use App\Services\UnavailabilityService;

enum ReservationType: string
{
    case Normal = 'Normal';
    case Capacity = 'Capacity';
    case Unavailability = 'Unavailability';

    /**
     * Returns the service class handling this type.
     */
    public function serviceClass(): ?string
    {
        return match ($this) {
            self::Normal => null, // normal reservations handled in main service
            self::Capacity => CapacityReservationService::class,
            self::Unavailability => UnavailabilityService::class,
        };
    }

    /**
     * Resolve the service handling type-specific reservation logic (or null for Normal).
     */
    public function service(): ?ReservationTypeServiceContract
    {
        return $this->serviceClass()
            ? app($this->serviceClass())
            : null;
    }

    /**
     * Returns the policy class for authorization.
     */
    public function policyClass(): string
    {
        return match ($this) {
            self::Normal => ReservationPolicy::class,
            self::Capacity => CapacityReservationPolicy::class,
            self::Unavailability => UnavailabilityPolicy::class,
        };
    }

    /**
     * Permission code base
     */
    public function model_name(): string
    {
        return match ($this) {
            self::Normal => 'reservation',
            self::Capacity => 'capacity_reservation',
            self::Unavailability => 'unavailability',
        };
    }

    /**
     * Returns the Eloquent relation name for this type.
     */
    public function relation(): ?string
    {
        return match ($this) {
            self::Normal => null,          // No relation for normal reservations
            self::Capacity => 'capacity',
            self::Unavailability => 'unavailability',
        };
    }


}
