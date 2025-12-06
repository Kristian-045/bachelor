<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use function Livewire\Volt\placeholder;

class SportFieldRequest extends FormRequest
{
    public function rules(): array
    {

        $opening_hours_rules = [];
        for ($i = 0; $i < 7; $i++) {
            $opening_hours_rules['form_data.opening_hours.' . $i . '.close'] =
                [
                    'required_if:form_data.opening_hours.' . $i . '.closed,false',
                    'after:form_data.opening_hours.' . $i . '.open',
                ];
        }

        return [
            'form_data.name' => ['required', 'string', 'max:255'],
            'form_data.image' => ['nullable', 'image', 'max:4096'],
            'form_data.capacity' => ['nullable', 'integer', 'min:1'],
            'form_data.hourly_rate' => ['required', 'numeric', 'min:0'],

            'form_data.min_booking_duration' => ['required', 'integer', 'min:1'],
            'form_data.max_booking_duration' => ['required', 'integer', 'gte:form_data.min_booking_duration'],

            'form_data.opening_hours' => ['required', 'array', 'size:7'],
            'form_data.opening_hours.*.closed' => ['required', 'boolean'],
            'form_data.opening_hours.*.open' => [
                'nullable',
                'regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'
            ],
            'form_data.opening_hours.*.close' => [
                'nullable',
                'regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'
            ],
            ...$opening_hours_rules,

            'form_data.contact_information.name' => ['nullable', 'string', 'max:255'],
            'form_data.contact_information.email' => ['nullable', 'email', 'max:255'],
            'form_data.contact_information.phone' => ['nullable', 'string', 'max:50'],

            'form_data.description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'form_data.name' => __('name'),
            'form_data.image' => __('image'),
            'form_data.capacity' => __('capacity'),
            'form_data.hourly_rate' => __('hourly rate'),
            'form_data.min_booking_duration' => __('minimal booking duration'),
            'form_data.max_booking_duration' => __('maximal booking duration'),
            'form_data.opening_hours.*.closed' => __('closed'),
            'form_data.opening_hours.*.open' => __('opening time'),
            'form_data.opening_hours.*.close' => __('closing time'),
            'form_data.contact_information.name' => __('name'),
            'form_data.contact_information.email' => __('email'),
            'form_data.contact_information.phone' => __('phone number'),
            'form_data.description' => __('description'),
        ];
    }

    public function messages(): array
    {
        return [
            'form_data.max_booking_duration.gte' => __('The maximal booking duration must be greater than or equal to the minimal booking duration.'),
        ];
    }

}
