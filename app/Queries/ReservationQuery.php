<?php

namespace App\Queries;

use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\Enums\FilterOperator;

class ReservationQuery extends BaseQuery
{
    public function model(): string
    {
        return Reservation::class;
    }

    public function allowedFilters(): array
    {
        return [
            AllowedFilter::exact('id'),
            AllowedFilter::exact('template_id'),
            AllowedFilter::callback('reservers', function (Builder $query, $value) {
                if (blank($value)) {
                    return;
                }
                $pairs = [];
                $items = is_array($value) ? $value : explode(',', $value);

                foreach ($items as $item) {
                    if (is_array($item)) {
                        $pairs[] = $item;
                    } elseif (is_string($item) && str_contains($item, ':')) {
                        [$type, $id] = explode(':', $item);
                        // Handle potential short names or full class names
                        if (! str_contains($type, '\\')) {
                            $type = "App\\Models\\$type";
                        }
                        $pairs[] = ['reserver_id' => $id, 'reserver_type' => $type];
                    }
                }

                if (empty($pairs)) {
                    return;
                }

                $query->where(function ($q) use ($pairs) {
                    foreach ($pairs as $pair) {
                        $q->orWhere(function ($sub_q) use ($pair) {
                            $sub_q->where('reserver_id', $pair['reserver_id'])
                                ->where('reserver_type', $pair['reserver_type']);
                        });

                        // get user attendance on capacity reservation
                        if ($pair['reserver_type'] === User::class) {
                            $q->orWhereHas('attendees', function (Builder $sub_q) use ($pair) {
                                $sub_q->where('user_id', $pair['reserver_id']);
                            });
                        }
                    }
                });
            }),
            AllowedFilter::callback('sport_fields', function (Builder $query, $ids) {
                if (blank($ids)) {
                    return;
                }
                if (is_string($ids)) {
                    $ids = explode(',', $ids);
                }
                $query->whereIn('sport_field_id', (array) $ids);
            }),
            AllowedFilter::callback('type', function (Builder $query, $types) {
                if (blank($types)) {
                    return;
                }
                if (is_string($types)) {
                    $types = explode(',', $types);
                }
                $query->whereIn('type', (array) $types);
            }),
            AllowedFilter::callback('date_from', function (Builder $query, $date) {
                if (blank($date)) {
                    return;
                }
                $query->whereDate('start_time', '>=', $date);
            }),
            AllowedFilter::callback('date_to', function (Builder $query, $date) {
                if (blank($date)) {
                    return;
                }
                $query->whereDate('start_time', '<=', $date);
            }),
            AllowedFilter::operator('end_time', FilterOperator::DYNAMIC),
            AllowedFilter::operator('start_time', FilterOperator::DYNAMIC),
            AllowedFilter::callback('verified', function (Builder $query, $value) {
                if (blank($value)) {
                    return;
                }
                if ($value === 'yes') {
                    $query->whereNotNull('verified_at');
                } elseif ($value === 'no') {
                    $query->whereNull('verified_at');
                }
            }),
        ];
    }

    public function allowedSorts(): array
    {
        return [
            'start_time',
            'end_time',
            'type',
            'total_cost',
            AllowedSort::callback('sport_field_name', function (Builder $query, bool $descending) {
                $query->orderBy(
                    SportField::select('name')
                        ->whereColumn('sport_fields.id', 'reservations.sport_field_id')
                        ->limit(1),
                    $descending ? 'desc' : 'asc'
                );
            }),
            AllowedSort::callback('reserver_name', function (Builder $query, bool $descending) {
                $direction = $descending ? 'DESC' : 'ASC';

                $query->orderByRaw("
                    LOWER(COALESCE(
                        (SELECT name FROM users
                         WHERE users.id = reservations.reserver_id
                         AND reservations.reserver_type = ?),
                        (SELECT name FROM groups
                         WHERE groups.id = reservations.reserver_id
                         AND reservations.reserver_type = ?),
                        (SELECT name FROM guests
                         WHERE guests.id = reservations.reserver_id
                         AND reservations.reserver_type = ?)
                    )) $direction
                ", [
                    User::class,
                    Group::class,
                    Guest::class,
                ]);
            }),
        ];
    }

    public function allowedIncludes(): array
    {
        return ['reserver', 'sportField', 'capacity', 'unavailability', 'attendees'];
    }

    protected function appendExtraPermissionScopes(Builder $query, $user): void
    {
        $query->orWhereHas('attendees', function ($aq) use ($user) {
            $aq->where('user_id', $user->id);
        });
    }
}
