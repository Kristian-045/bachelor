<?php

use Illuminate\Validation\ValidationException;

function remapValidationErrors(callable $callback, string $prefix = 'form_data')
{
    try {
        return $callback();
    } catch (ValidationException $e) {
        $prefixedErrors = collect($e->errors())
            ->mapWithKeys(function ($messages, $key) use ($prefix) {
                return ["{$prefix}.{$key}" => $messages];
            })
            ->all();

        throw ValidationException::withMessages($prefixedErrors);
    }
}
