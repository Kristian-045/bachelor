<?php

namespace App\Services;

use App\Data\ActionResult;
use Throwable;

abstract class BaseService
{
    protected static string $unauthorizedMessage = 'toast.you-dont-have-permission';

    protected static function tryAction(
        callable $callback,
        string|array|callable $success,
        string|array $error
    ): ActionResult {
        try {
            $result = $callback();

            if (is_string($success)) {
                $success = ['message' => $success];
            }

            if (is_callable($success)) {
                $success = $success($result);
            }

            return new ActionResult(
                ...['status' => 'success', ...$success],
            );
        } catch (Throwable $e) {
            if (is_string($error)) {
                $error = ['message' => $error];
            }

            report($e);

            dd($e);
            return new ActionResult(
                ...['status' => 'error', ...$error],
            );
        }
    }
}
