<?php

namespace App\Http\Requests;

use App\Http\Requests\Rules\StartTimeAfterNow;
use App\Http\Requests\Traits\HasReservationValidation;
use App\Http\Requests\Validators\ValidateFutureReservationLimit;
use App\Http\Requests\Validators\ValidateMinMaxReservationDuration;
use App\Http\Requests\Validators\ValidateOpeningHours;
use App\Http\Requests\Validators\ValidateTimeAvailable;
use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    use HasReservationValidation;

    public function rules(): array
    {
        $rules = array_merge(
            $this->getSharedBaseRules(),
            $this->getTypeSpecificRules(),
            $this->getReserverRules(),
            $this->getReservationSpecificRules(),
        );

        // Add custom rule for start_time
        $rules['reservation_data.start_time'] = array_merge(
            (array)$rules['reservation_data.start_time'],
            [new StartTimeAfterNow()]
        );

        return $rules;
    }

    /**
     * Get reservation-specific rules (not shared with templates)
     */
    protected function getReservationSpecificRules(): array
    {
        return [
            'reservation_data.date' => ['required', 'date', 'after_or_equal:' . date('d.m.Y')],
        ];
    }



    public function validationAttributes(): array
    {
        return array_merge(
            $this->getSharedValidationAttributes(),
            $this->getTypeSpecificValidationAttributes(),
        );
    }

    public function messages(): array
    {
        return $this->getTypeSpecificMessages();
    }

    public function after(): array
    {
        return [
            new ValidateTimeAvailable,
            new ValidateOpeningHours,
            new ValidateMinMaxReservationDuration,
            new ValidateFutureReservationLimit,
        ];
    }
}
