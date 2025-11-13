<?php

namespace App\Queries;

use App\Models\Group;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class GroupQuery extends BaseQuery
{
    function model(): string
    {
        return Group::class;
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
        ];
    }

    function allowedIncludes(): array
    {
        return [];
    }

    public function query(array $parameters = []): QueryBuilder
    {
        return parent::query($parameters)
            ->visibleToUser();
    }
}
