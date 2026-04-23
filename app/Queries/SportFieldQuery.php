<?php

namespace App\Queries;

use App\Models\SportField;
use Spatie\QueryBuilder\AllowedFilter;

class SportFieldQuery extends BaseQuery
{
    public function model(): string
    {
        return SportField::class;
    }

    public function allowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
        ];
    }

    public function allowedSorts(): array
    {
        return [
            'name',
            'capacity',
            'hourly_rate',
            'created_at',
        ];
    }

    public function allowedIncludes(): array
    {
        return [];
    }
}
