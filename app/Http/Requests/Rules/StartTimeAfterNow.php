<?php

namespace App\Http\Requests\Rules;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class StartTimeAfterNow implements DataAwareRule, ValidationRule
{
    protected $data = [];
    public function setData(array $data)
    {
        $this->data = $data['reservation_data'];
        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $date = Carbon::parse($this->data['date'].$this->data['start_time']);

        if($date->isPast()){
            $fail(__('validation.start_time_after_now'));
        }
    }
}
