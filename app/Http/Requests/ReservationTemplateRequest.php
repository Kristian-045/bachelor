<?php

namespace App\Http\Requests;

use App\Http\Requests\Traits\HasReservationValidation;
use App\Http\Requests\Validators\ValidateMinMaxReservationDuration;
use App\Http\Requests\Validators\ValidateOpeningHours;
use Illuminate\Foundation\Http\FormRequest;

class ReservationTemplateRequest extends FormRequest
{
    use HasReservationValidation;

    public function rules(): array
    {
        return array_merge(
            $this->getSharedBaseRules(),
            $this->getTypeSpecificRules(),
            $this->getReserverRules(),
            $this->getTemplateSpecificRules()
        );
    }

    /**
     * Get template-specific rules (not shared with reservations)
     */
    protected function getTemplateSpecificRules(): array
    {
        return [
            'reservation_data.from_date' => ['nullable', 'date', 'after_or_equal:' . date('d.m.Y')],
            'reservation_data.until_date' => ['nullable', 'date', 'after_or_equal:reservation_data.from_date'],
            'reservation_data.days_of_week' => ['required', 'array', 'min:1'],
            'reservation_data.days_of_week.*' => ['integer', 'between:0,6'],
        ];
    }

    public function validationAttributes(): array
    {
        return array_merge(
            $this->getSharedValidationAttributes(),
            $this->getTypeSpecificValidationAttributes(),
            $this->getTemplateValidationAttributes()
        );
    }

    /**
     * Get template-specific validation attributes
     */
    protected function getTemplateValidationAttributes(): array
    {
        return [
            'reservation_data.from_date' => __('from date'),
            'reservation_data.until_date' => __('until date'),
            'reservation_data.days_of_week' => __('days of week'),
            'reservation_data.is_active' => __('active'),
        ];
    }

    public function messages(): array
    {
        return array_merge(
            $this->getTypeSpecificMessages(),
            [
            ]
        );
    }

    public function after(): array
    {
        return [
            // Note: ValidateTimeAvailable might not apply to templates
            // as they don't check against existing reservations at validation time
            new ValidateOpeningHours,
            new ValidateMinMaxReservationDuration
        ];
    }
}
