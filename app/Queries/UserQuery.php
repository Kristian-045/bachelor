<?php

namespace App\Queries;

use App\Models\User;
use Spatie\QueryBuilder\AllowedFilter;

class UserQuery extends BaseQuery
{
    function model(): string
    {
        return User::class;
    }

    function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('id'),
            AllowedFilter::partial('name'),
            AllowedFilter::partial('email'),
            AllowedFilter::trashed(),
        ];
    }

    function allowedSorts(): array
    {
        return ['id', 'name', 'email', 'created_at'];
    }

    function allowedIncludes(): array
    {
        return [];
    }
}
