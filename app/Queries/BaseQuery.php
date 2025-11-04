<?php

namespace App\Queries;

abstract class BaseQuery
{

    protected string $model_class;
    protected array $allowed_filters;
    protected array $allowed_sorts;
    protected array $allowed_includes;

    protected function get()
    {

    }
}
