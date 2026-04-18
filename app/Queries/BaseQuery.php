<?php

namespace App\Queries;

use App\Models\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

abstract class BaseQuery
{
    abstract public function model(): string;

    abstract public function allowedFilters(): array;

    abstract public function allowedSorts(): array;

    abstract public function allowedIncludes(): array;

    public function query(array $parameters = []): QueryBuilder
    {
        // Strip pagination parameters from filters to avoid strict Spatie exceptions
        if (isset($parameters['filter']) && is_array($parameters['filter'])) {
            $parameters['filter'] = array_filter(
                $parameters['filter'],
                fn($key) => !str_ends_with($key, '-page'),
                ARRAY_FILTER_USE_KEY
            );
        }

        $request = new Request($parameters);
        return QueryBuilder::for($this->model(), $request)
            ->allowedFilters($this->allowedFilters())
            ->allowedSorts($this->allowedSorts())
            ->allowedIncludes($this->allowedIncludes());

    }

    public function applyPermissionScope(
        QueryBuilder $query,
        string       $permissionBase,
        ?string      $reserverTypeColumn = 'reserver_type',
        string       $reserverIdColumn = 'reserver_id'
    ): QueryBuilder
    {
        $user = auth()->user();

        if ($user && !$user->canPerform('manage', $permissionBase)) {
            $groupIds = $user->getGroupsWithPermission("manage_{$permissionBase}_group");

            $query->where(function (Builder $q) use ($groupIds, $reserverTypeColumn, $reserverIdColumn) {
                if ($reserverTypeColumn) {
                    $q->where($reserverTypeColumn, Group::class)
                        ->whereIn($reserverIdColumn, $groupIds);
                } else {
                    $q->whereIn($reserverIdColumn, $groupIds);
                }
            });
        }

        return $query;
    }
}
