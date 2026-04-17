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
    ): QueryBuilder {
        $user = auth()->user();

        if ($user && !$user->canPerform('manage', $permissionBase)) {
            $groupIds = $user->roles()
                ->whereHas('permissions', fn($q) => $q->where('code', "manage_{$permissionBase}_group"))
                ->pluck('group_user.group_id');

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
