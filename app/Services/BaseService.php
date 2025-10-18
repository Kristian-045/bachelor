<?php

namespace App\Services;

use App\Data\ActionResult;
use Throwable;

abstract class BaseService
{
    protected static string $unauthorizedMessage = 'You do not have permission.';

    protected static function tryAction(callable $callback, string $success, string $error): ActionResult
    {
        try {
            $callback();

            return ActionResult::success($success);
        } catch (Throwable $e) {
            report($e);

            return ActionResult::error($error);
        }
    }
}
