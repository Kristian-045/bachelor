<?php

namespace App\Queries;

use App\Models\Group;
use App\Models\User;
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
                fn ($key) => ! str_ends_with($key, '-page'),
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
        string $permissionBase,
        ?string $reserverTypeColumn = 'reserver_type',
        string $reserverIdColumn = 'reserver_id'
    ): QueryBuilder {
        $user = auth()->user();

        if ($user && ! $user->canPerform('manage', $permissionBase)) {
            $groupIds = $user->getGroupsWithPermission("manage_{$permissionBase}_group");

            $query->where(function (Builder $q) use ($user, $groupIds, $reserverTypeColumn, $reserverIdColumn) {
                // User's own items
                if ($reserverTypeColumn && $reserverIdColumn) {
                    $q->orWhere(function ($sub) use ($user, $reserverTypeColumn, $reserverIdColumn) {
                        $sub->where($reserverTypeColumn, User::class)
                            ->where($reserverIdColumn, $user->id);
                    });
                }

                // Hook for subclasses to add model-specific scopes (e.g. attendees for reservations)
                $this->appendExtraPermissionScopes($q, $user);

                // Group-based access
                if (! empty($groupIds)) {
                    if ($reserverTypeColumn) {
                        $q->orWhere(function ($sub) use ($groupIds, $reserverTypeColumn, $reserverIdColumn) {
                            $sub->where($reserverTypeColumn, Group::class)
                                ->whereIn($reserverIdColumn, $groupIds);
                        });
                    } else {
                        $q->orWhereIn($reserverIdColumn, $groupIds);
                    }
                }
            });
        }

        return $query;
    }

    /**
     * Hook for subclasses to append model-specific permission scopes.
     */
    protected function appendExtraPermissionScopes(Builder $query, $user): void
    {
        // To be overridden by subclasses
    }
}
