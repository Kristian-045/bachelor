<?php

namespace App\Queries;

use App\Models\Reservation;
use PHPUnit\Util\Filter;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\Enums\FilterOperator;

class ReservationQuery extends BaseQuery
{
    function model(): string
    {
        return Reservation::class;
    }

    function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('sport_field_id'),
            AllowedFilter::exact('reserver_type'),
            AllowedFilter::exact('reserver_id'),
            AllowedFilter::operator('start_time', FilterOperator::DYNAMIC),
            AllowedFilter::operator('end_time', FilterOperator::DYNAMIC),
        ];
    }

    function allowedSorts(): array
    {
        return ['start_time', 'end_time'];
    }

    function allowedIncludes(): array
    {
        return ['reserver', 'sportField'];
    }
}
