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
            AllowedFilter::callback('created_at_from', function ($query, $value) {
                if (blank($value)) return;
                $query->whereDate('created_at', '>=', $value);
            }),
            AllowedFilter::callback('created_at_to', function ($query, $value) {
                if (blank($value)) return;
                $query->whereDate('created_at', '<=', $value);
            }),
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
