<?php

namespace App\Queries;

use App\Models\Group;
use Illuminate\Database\Eloquent\Builder;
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
            AllowedFilter::callback('user', function (Builder $query, $value) {
                $query->whereHas('users', function ($q) use ($value) {
                    $q->where('users.id', $value);
                });
            })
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
