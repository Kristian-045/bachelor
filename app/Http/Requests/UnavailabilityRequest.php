<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnavailabilityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'reason'=>'nullable|string',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'reason'=>__('reason'),
        ];
    }

    public function after(): array
    {
        return [
        ];
    }
}
