<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    private ?int $updatingId = null;

    public function setUpdatingId(?int $id): void
    {
        $this->updatingId = $id;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore($this->updatingId),
            ],
            'phone' => [
                'nullable',
                'max:32',
            ],
            'is_verified' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name' => __('Name'),
            'email' => __('Email'),
            'phone' => __('Phone'),
        ];
    }
}
