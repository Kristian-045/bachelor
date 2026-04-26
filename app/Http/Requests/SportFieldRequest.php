<?php

namespace App\Http\Requests;

use App\Models\SportField;
use Illuminate\Foundation\Http\FormRequest;

class SportFieldRequest extends FormRequest
{
    protected ?int $updatingId = null;

    public function setUpdatingId(int $id): self
    {
        $this->updatingId = $id;

        return $this;
    }

    protected function prepareForValidation(): void
    {
        $isUpdate = $this->updatingId !== null || $this->route('sport_field') !== null;
        $sportField = $this->route('sport_field');

        if ($isUpdate && ! $sportField && $this->updatingId) {
            $sportField = SportField::find($this->updatingId);
        }

        if ($isUpdate && $sportField) {
            $this->mergeIfMissing([
                'name' => $sportField->name,
                'capacity' => $sportField->capacity,
                'hourly_rate' => $sportField->hourly_rate,
                'min_booking_duration' => $sportField->min_booking_duration,
                'max_booking_duration' => $sportField->max_booking_duration,
                'opening_hours' => $sportField->opening_hours,
                'contact_information' => $sportField->contact_information,
                'description' => $sportField->description,
            ]);
        }
    }

    public function rules(): array
    {
        $isUpdate = $this->updatingId !== null || $this->isMethod('put') || $this->isMethod('patch');
        $required = $isUpdate ? 'sometimes' : 'required';

        $opening_hours_rules = [];
        for ($i = 0; $i < 7; $i++) {
            $opening_hours_rules['opening_hours.'.$i.'.open'] = [
                'required_if:opening_hours.'.$i.'.closed,false',
            ];
            $opening_hours_rules['opening_hours.'.$i.'.close'] = [
                'required_if:opening_hours.'.$i.'.closed,false',
                'after:opening_hours.'.$i.'.open',
            ];
        }

        return [
            'name' => [$required, 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'hourly_rate' => [$required, 'numeric', 'min:0'],
            'min_booking_duration' => [$required, 'integer', 'min:1'],
            'max_booking_duration' => [$required, 'integer', 'gte:min_booking_duration'],
            'opening_hours' => [$required, 'array', 'size:7'],
            'opening_hours.*.closed' => ['required', 'boolean'],
            'opening_hours.*.open' => ['nullable', 'regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'],
            'opening_hours.*.close' => ['nullable', 'regex:/^(?:[01]\d|2[0-3]):[0-5]\d$/'],
            ...$opening_hours_rules,
            'contact_information.name' => ['nullable', 'string', 'max:255'],
            'contact_information.email' => ['nullable', 'email', 'max:255'],
            'contact_information.phone' => [
                'nullable',
                'string',
                'min:6',
                'max:32',
                'regex:/^[+]?[\d\s\-\/\(\)]+$/',
            ],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'image' => __('image'),
            'capacity' => __('capacity'),
            'hourly_rate' => __('hourly rate'),
            'min_booking_duration' => __('minimal booking duration'),
            'max_booking_duration' => __('maximal booking duration'),
            'opening_hours.*.closed' => __('closed'),
            'opening_hours.*.open' => __('opening time'),
            'opening_hours.*.close' => __('closing time'),
            'contact_information.name' => __('name'),
            'contact_information.email' => __('email'),
            'contact_information.phone' => __('phone number'),
            'description' => __('description'),
        ];
    }
}
