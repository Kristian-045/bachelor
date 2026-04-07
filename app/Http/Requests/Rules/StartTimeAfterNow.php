<?php

namespace App\Http\Requests\Rules;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class StartTimeAfterNow implements DataAwareRule, ValidationRule
{
    protected ?string $date = null;
    protected ?string $startTime = null;

    public function setData(array $data)
    {

        $this->date = $data['date'] ?? null;
        $this->startTime = $data['start_time'] ?? null;
        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!isset($this->date, $this->startTime)) {
            return;
        }

        $date = Carbon::parse($this->date . ' ' . $this->startTime);

        if ($date->isPast()) {
            $fail(__('validation.start_time_after_now'));
        }
    }
}
