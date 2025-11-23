<?php

namespace App\Http\Requests;

use App\Http\Requests\Validators\ValidateOverlappingUnavailability;
use Illuminate\Foundation\Http\FormRequest;

class SportFieldUnavailabilityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'form_data.reason' => [
                'nullable',
                'string',
                'max:255'
            ],

            'form_data.sport_field_id' => [
                'required',
                'integer',
                'exists:sport_fields,id',
            ],

            'form_data.start_time' => [
                'required',
                'date',
            ],

            'form_data.end_time' => [
                'required',
                'date',
                'after:form_data.start_time',
            ],
        ];
    }


    public function validationAttributes(): array
    {
        return [
            'form_data.reason' => __('reason'),
            'form_data.sport_field_id' => __('sport field'),
            'form_data.start_time' => __('start time'),
            'form_data.end_time' => __('end time'),
        ];
    }

    public function after(): array
    {
        return [
            new ValidateOverlappingUnavailability()
        ];
    }
}
