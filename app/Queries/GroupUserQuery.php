<?php

namespace App\Queries;

use App\Models\Group;
use App\Models\GroupUser;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class GroupUserQuery extends BaseQuery
{
    function model(): string
    {
        return GroupUser::class;
    }

    function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('user_id'),
            AllowedFilter::exact('group_id'),
        ];
    }

    function allowedSorts(): array
    {
        return [
        ];
    }

    function allowedIncludes(): array
    {
        return [];
    }

}
