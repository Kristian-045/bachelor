<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CapacityReservationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title'=>'nullable|string',
            'cost'=>'required|numeric',
            'max_people'=>'required|int|gt:0',
        ];
    }


    public function validationAttributes(): array
    {
        return [
            'title'=>__('title'),
            'cost'=>__('cost'),
            'max_people'=>__('max people'),
        ];
    }

    public function after(): array
    {
        return [
        ];
    }
}
