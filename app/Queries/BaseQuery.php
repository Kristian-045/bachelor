<?php

namespace App\Queries;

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
}
