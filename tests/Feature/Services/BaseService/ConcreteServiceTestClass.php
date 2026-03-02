<?php

namespace Tests\Feature\Services\BaseService;

use App\Data\ActionResult;
use App\Services\BaseService;
use Illuminate\Foundation\Http\FormRequest;

class ConcreteServiceTestClass extends BaseService
{
    public static function callTryAction(
        callable $callback,
        string $success,
        string $error
    ): ActionResult {
        return static::tryAction($callback, $success, $error);
    }

    public static function callTryTransactionalAction(
        callable $callback,
        string $success,
        string $error
    ): ActionResult {
        return static::tryTransactionalAction($callback, $success, $error);
    }

    public static function callValidateWithRequest(array $data, FormRequest $request): array
    {
        return static::validateWithRequest($data, $request);
    }

    public static function getUnauthorizedMessage(): string
    {
        return static::$unauthorizedMessage;
    }
}

