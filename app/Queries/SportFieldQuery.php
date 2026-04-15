<?php

namespace App\Queries;

use App\Models\SportField;
use Spatie\QueryBuilder\AllowedFilter;

class SportFieldQuery extends BaseQuery
{
    function model(): string
    {
        return SportField::class;
    }

    function allowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
        ];
    }

    function allowedSorts(): array
    {
        return [
            'name',
            'capacity',
            'hourly_rate',
            'created_at',
        ];
    }

    function allowedIncludes(): array
    {
        return [];
    }
}
