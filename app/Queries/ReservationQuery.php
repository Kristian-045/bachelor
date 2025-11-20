<?php

namespace App\Queries;

use App\Models\Reservation;
use Illuminate\Database\Eloquent\Builder;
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
            AllowedFilter::callback('reservers', function (Builder $query, $pairs) {
                $query->where(function ($q) use ($pairs) {
                    foreach ($pairs as $pair) {
                        $q->orWhere(function ($sub_q) use ($pair) {
                            $sub_q->where('reserver_id', $pair['reserver_id'])
                                ->where('reserver_type', $pair['reserver_type']);
                        });
                    }
                });
            }),
            AllowedFilter::callback('sport_fields', function (Builder $query, $ids) {
                $query->whereIn('sport_field_id', (array)$ids);
            }),
            AllowedFilter::operator('end_time', FilterOperator::DYNAMIC),
            AllowedFilter::operator('start_time', FilterOperator::DYNAMIC),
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
