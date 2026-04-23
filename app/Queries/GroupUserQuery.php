<?php

namespace App\Queries;

use App\Models\GroupUser;
use App\Queries\Sorts\SortByRelationship;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;

class GroupUserQuery extends BaseQuery
{
    public function model(): string
    {
        return GroupUser::class;
    }

    public function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('user_id'),
            AllowedFilter::exact('group_id'),
        ];
    }

    public function allowedSorts(): array
    {
        return [
            AllowedSort::custom('user.name', new SortByRelationship, 'user.name'),
            AllowedSort::custom('user.email', new SortByRelationship, 'user.email'),
        ];
    }

    public function allowedIncludes(): array
    {
        return [];
    }
}
