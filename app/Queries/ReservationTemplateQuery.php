<?php

namespace App\Queries;

use App\Models\ReservationTemplate;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\Enums\FilterOperator;
use Spatie\QueryBuilder\QueryBuilder;

class ReservationTemplateQuery extends BaseQuery
{
    public function model(): string
    {
        return ReservationTemplate::class;
    }

    public function query(array $parameters = []): QueryBuilder
    {
        return parent::query($parameters);
    }

    public function allowedFilters(): array
    {
        return [
            // Morph reserver filter
            AllowedFilter::callback('reservers', static function (Builder $query, $value) {
                $pairs = [];
                $items = is_array($value) ? $value : explode(',', $value);

                foreach ($items as $item) {
                    if (is_array($item)) {
                        $pairs[] = $item;
                    } elseif (is_string($item) && str_contains($item, ':')) {
                        [$type, $id] = explode(':', $item);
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
                        $q->orWhere(function ($subQ) use ($pair) {
                            $subQ->where('reserver_id', $pair['reserver_id'])
                                ->where('reserver_type', $pair['reserver_type']);
                        });
                    }
                });
            }),

            // Sport field filter
            AllowedFilter::callback('sport_fields', static function (Builder $query, $ids) {
                if (is_string($ids)) {
                    $ids = explode(',', $ids);
                }
                $query->whereIn('sport_field_id', (array) $ids);
            }),

            // Date range filters
            AllowedFilter::operator('from_date', FilterOperator::DYNAMIC),
            AllowedFilter::operator('until_date', FilterOperator::DYNAMIC),
            AllowedFilter::operator('generated_until_date', FilterOperator::DYNAMIC),

            // Time filters
            AllowedFilter::operator('start_time', FilterOperator::DYNAMIC),
            AllowedFilter::operator('end_time', FilterOperator::DYNAMIC),

            // Type enum filter
            AllowedFilter::exact('type'),
        ];
    }

    public function allowedSorts(): array
    {
        return [
            'from_date',
            'until_date',
            'start_time',
            'end_time',
            'created_at',
        ];
    }

    public function allowedIncludes(): array
    {
        return [
            'reserver',
            'sportField',
            'creator',
            'capacity',
            'unavailability',
        ];
    }
}
