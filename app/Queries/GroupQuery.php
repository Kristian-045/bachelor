<?php

namespace App\Queries;

use App\Models\Group;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class GroupQuery extends BaseQuery
{
    public function model(): string
    {
        return Group::class;
    }

    public function allowedFilters(): array
    {
        return [
            AllowedFilter::partial('name'),
            AllowedFilter::callback('user', function (Builder $query, $value) {
                if (blank($value)) {
                    return;
                }
                $query->whereHas('users', function ($q) use ($value) {
                    $q->where('users.id', $value);
                });
            }),
            AllowedFilter::trashed(),
            AllowedFilter::exact('is_public'),
            AllowedFilter::callback('created_at_from', function ($query, $value) {
                if (blank($value)) {
                    return;
                }
                $query->whereDate('created_at', '>=', $value);
            }),
            AllowedFilter::callback('created_at_to', function ($query, $value) {
                if (blank($value)) {
                    return;
                }
                $query->whereDate('created_at', '<=', $value);
            }),
        ];
    }

    public function allowedSorts(): array
    {
        return [
            'name',
            'created_at',
            'is_public',
            'users_count',
        ];
    }

    public function allowedIncludes(): array
    {
        return ['creator'];
    }

    public function query(array $parameters = []): QueryBuilder
    {
        return parent::query($parameters)
            ->withCount('users')
            ->visibleToUser();
    }
}
