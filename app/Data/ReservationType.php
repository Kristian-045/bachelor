<?php

namespace App\Data;

use App\Http\Requests\CapacityReservationRequest;
use App\Http\Requests\UnavailabilityRequest;
use App\Models\CapacityReservation;
use App\Models\Unavailability;
use App\Policies\CapacityReservationPolicy;
use App\Policies\UnavailabilityPolicy;
use App\Services\CapacityReservationService;
use App\Services\Interfaces\ReservationTypeServiceContract;
use App\Services\UnavailabilityService;
use Illuminate\Foundation\Http\FormRequest;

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

    public function policyClass(): ?string
    {
        return match ($this) {
            self::Capacity => CapacityReservationPolicy::class,
            self::Unavailability => UnavailabilityPolicy::class,
            self::Normal => null,
        };
    }

    /**
     * Returns the model class of extension
     * (for now used in only in authorization).
     */
    public function modelClass(): ?string
    {
        return match ($this) {
            self::Normal => null,
            self::Capacity => CapacityReservation::class,
            self::Unavailability => Unavailability::class,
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

    /**
     * Returns the Request class for this type.
     */
    public function requestClass(): ?string
    {
        return match ($this) {
            self::Normal => null,
            self::Capacity => CapacityReservationRequest::class,
            self::Unavailability => UnavailabilityRequest::class,
        };
    }

    public function requestInstance(): ?FormRequest
    {
        $class = $this->requestClass();
        if (!$class) {
            return null;
        }
        return new $class();
    }

}
