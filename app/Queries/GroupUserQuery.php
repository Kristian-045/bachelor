<?php

namespace App\Queries;

use App\Models\Group;
use App\Models\GroupUser;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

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
        ];
    }

    public function allowedIncludes(): array
    {
        return [];
    }

}
