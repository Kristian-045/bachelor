<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CapacityReservationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'nullable|string',
            'cost' => 'required|numeric|min:0',
            'max_people' => 'required|integer|min:1',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'title' => __('title'),
            'cost' => __('cost'),
            'max_people' => __('max people'),
        ];
    }
}
