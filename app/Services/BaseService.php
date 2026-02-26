<?php

namespace App\Services;

use App\Data\ActionResult;
use DB;
use Illuminate\Foundation\Http\FormRequest;
use Throwable;
use Validator;

abstract class BaseService
{
    protected static string $unauthorizedMessage = 'toast.you-dont-have-permission';

    protected static function tryAction(
        callable $callback,
        string   $success_message,
        string   $error_message
    ): ActionResult
    {
        try {
            $result = $callback();

            if ($result instanceof ActionResult) {
                return $result;
            }

            return ActionResult::success($success_message, $result);

        } catch (Throwable $e) {
            if (config('app.developing')){
                dd($e);
            }
            report($e);
            return ActionResult::error($error_message);
        }
    }

    protected static function tryTransactionalAction(
        callable $callback,
        string   $success,
        string   $error
    ): ActionResult
    {
        return self::tryAction(
            static function () use ($callback) {
                return DB::transaction($callback);
            },
            $success,
            $error
        );
    }

    protected static function validateWithRequest(array $data, FormRequest $request): array
    {
        return Validator::make(
            $data,
            $request->rules(),
            $request->messages(),
            $request->validationAttributes()
        )->validate();
    }

}
