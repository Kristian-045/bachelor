<?php

namespace App\Queries;

use App\Models\Guest;
use Spatie\QueryBuilder\AllowedFilter;

class GuestQuery extends BaseQuery
{
    public function model(): string
    {
        return Guest::class;
    }

    public function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('id'),
            AllowedFilter::partial('name'),
            AllowedFilter::partial('email'),
            AllowedFilter::trashed(),
            AllowedFilter::callback('phone', function ($query, $value) {
                if (blank($value)) {
                    return;
                }
                $value = str_replace(' ', '', $value);
                $query->whereRaw("REPLACE(phone, ' ', '') LIKE ?", ["%{$value}%"]);
            }),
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
        return ['id', 'name', 'email', 'created_at'];
    }

    public function allowedIncludes(): array
    {
        return [];
    }
}
