<?php

namespace App\Services\Traits;

trait HasServiceCache
{
    protected array $requestCache = [];

    protected function remember(string $key, callable $callback)
    {
        if (!array_key_exists($key, $this->requestCache)) {
            $this->requestCache[$key] = $callback();
        }

        return $this->requestCache[$key];
    }

    protected function forget(string $key): void
    {
        unset($this->requestCache[$key]);
    }

    protected function forgetAll(): void
    {
        $this->requestCache = [];
    }
}

