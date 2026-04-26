<?php

namespace App\Queries;

use App\Models\User;
use Spatie\QueryBuilder\AllowedFilter;

class UserQuery extends BaseQuery
{
    public function model(): string
    {
        return User::class;
    }

    public function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('id'),
            AllowedFilter::partial('name'),
            AllowedFilter::partial('email'),
            AllowedFilter::callback('phone', function ($query, $value) {
                if (blank($value)) {
                    return;
                }
                $value = str_replace(' ', '', $value);
                $query->whereRaw("REPLACE(phone, ' ', '') LIKE ?", ["%{$value}%"]);
            }),
            AllowedFilter::trashed(),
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
            AllowedFilter::callback('verified', function ($query, $value) {
                if (blank($value)) {
                    return;
                }
                if ($value === 'yes') {
                    $query->whereNotNull('email_verified_at');
                } elseif ($value === 'no') {
                    $query->whereNull('email_verified_at');
                }
            }),
        ];
    }

    public function allowedSorts(): array
    {
        return ['id', 'name', 'email', 'created_at'];
    }

    public function allowedIncludes(): array
    {
        return ['groups', 'roles'];
    }
}
