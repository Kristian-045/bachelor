<?php

namespace App\Queries;

use App\Models\ReservationAttendee;
use Spatie\QueryBuilder\AllowedFilter;

class ReservationAttendeeQuery extends BaseQuery
{
    public function model(): string
    {
        return ReservationAttendee::class;
    }

    public function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('user_id'),
            AllowedFilter::exact('capacity_reservation_id'),
            AllowedFilter::exact('status'),
        ];
    }

    public function allowedSorts(): array
    {
        return [
            'created_at',
            'updated_at',
        ];
    }

    public function allowedIncludes(): array
    {
        return [
            'user',
            'capacityReservation',
        ];
    }
}
