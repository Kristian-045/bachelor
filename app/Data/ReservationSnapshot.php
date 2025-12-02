<?php

namespace App\Data;

use Illuminate\Support\Str;

class ReservationSnapshot
{
    public function __construct(public array $data)
    {
        foreach ($this->data as $key => $value) {
            if (is_array($value)) {
                $this->data[Str::camel($key)] = new self($value);
            }
        }
    }

    public function __get($key)
    {
        return $this->data[$key] ?? null;
    }

    public function __isset($key)
    {
        return isset($this->data[$key]);
    }
}
