<?php

namespace App\Http\Requests\Rules;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class StartTimeAfterNow implements DataAwareRule, ValidationRule
{
    protected $date = [];
    protected $startTime = [];
    public function setData(array $data)
    {
        $this->date= $data['date'];
        $this->startTime = $data['start_time'];
        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $date = Carbon::parse($this->date.$this->startTime);

        if($date->isPast()){
            $fail(__('validation.start_time_after_now'));
        }
    }
}
