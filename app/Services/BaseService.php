<?php

namespace App\Services;

use App\Data\ActionResult;
use Throwable;
use function Laravel\Prompts\select;


abstract class BaseService
{
    protected static string $unauthorizedMessage = 'You do not have permission.';

    protected static function tryAction(
        callable              $callback,
        string|array|callable $success,
        string|array          $error
    ): ActionResult
    {
        try {
            $result = $callback();

            if (is_string($success)) {
                $success = ['message' => $success];
            }

            if (is_callable($success)) {
                $success = $success($result);
            }


            return new  ActionResult(
                ...['status' => 'success', ...$success],
            );
        } catch (Throwable $e) {
            if (isString($error)) {
                $error = ['message' => $error];
            }

            report($e);

            return new  ActionResult(
                ...['status' => 'error', ...$error],
            );
        }
    }


}
