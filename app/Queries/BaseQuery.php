<?php

namespace App\Queries;

use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

abstract class BaseQuery
{
    abstract function model(): string;

    abstract function allowedFilters(): array;

    abstract function allowedSorts(): array;

    abstract function allowedIncludes(): array;

    public function query(array $parameters = []): QueryBuilder
    {
        $request = new Request($parameters);
        return QueryBuilder::for($this->model(), $request)
            ->allowedFilters($this->allowedFilters())
            ->allowedSorts($this->allowedSorts())
            ->allowedIncludes($this->allowedIncludes());

    }
}
