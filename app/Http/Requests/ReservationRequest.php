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
            $this->getGuestRules()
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

    /**
     * Get guest rules for non-authenticated users
     */
    protected function getGuestRules(): array
    {
        if (auth()->check()) {
            return [];
        }

        return [
            'guest_data.name' => ['exclude_if:is_creating,false', 'required', 'string', 'max:255'],
            'guest_data.email' => ['exclude_if:is_creating,false', 'required', 'email', 'max:255'],
            'guest_data.phone' => ['exclude_if:is_creating,false', 'required', 'string', 'max:20'],
        ];
    }

    public function validationAttributes(): array
    {
        return array_merge(
            $this->getSharedValidationAttributes(),
            $this->getTypeSpecificValidationAttributes(),
            $this->getGuestValidationAttributes()
        );
    }

    /**
     * Get guest validation attributes
     */
    protected function getGuestValidationAttributes(): array
    {
        return [
            'guest_data.name' => __('name'),
            'guest_data.email' => __('email'),
            'guest_data.phone' => __('phone'),
        ];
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
