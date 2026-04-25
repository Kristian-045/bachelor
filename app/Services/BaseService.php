<?php

namespace App\Services;

use App\Data\ActionResult;
use DB;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Throwable;
use Validator;

abstract class BaseService
{
    protected static string $unauthorizedMessage = 'toast.you-dont-have-permission';

    protected static function tryAction(
        callable $callback,
        string $success_message,
        string $error_message
    ): ActionResult {
        try {
            $result = $callback();

            if ($result instanceof ActionResult) {
                return $result;
            }

            return ActionResult::success($success_message, $result);

        } catch (ValidationException $e) {
            // Rethrow validation errors from validators
            throw $e;
        } catch (Throwable $e) {
            if (app()->isLocal() && ! app()->runningUnitTests()) {
                dd($e);
            }
            report($e);

            return ActionResult::error($error_message, httpCode: 500);
        }
    }

    protected static function tryTransactionalAction(
        callable $callback,
        string $success,
        string $error
    ): ActionResult {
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
        $request->merge($data);

        if (method_exists($request, 'prepareForValidation')) {
            (function () {
                $this->prepareForValidation();
            })->call($request);
            
            // Re-fetch the data after it's been prepared/normalized
            $data = $request->all();
        }

        return Validator::make(
            $data,
            $request->rules(),
            $request->messages(),
            $request->validationAttributes()
        )->validate();
    }

    protected static function validateAfterWithRequest(array $data, FormRequest $request): void
    {
        $validator = Validator::make(
            $data,
            [],
            $request->messages(),
            $request->validationAttributes()
        );

        foreach ($request->after() as $afterValidator) {
            $validator->after($afterValidator);
        }

        $validator->validate();
    }
}
