<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    private ?int $updatingId = null;

    public function authorize(): bool
    {
        return true;
    }

    public function setUpdatingId(?int $id): void
    {
        $this->updatingId = $id;
    }

    public function rules(): array
    {
        $rules = [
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
        ];

        if ($this->updatingId === null) {
            $rules['password'] = ['required', 'string', 'confirmed', 'min:8'];
            $rules['device_name'] = ['nullable', 'string'];
            $rules['gdpr_agreement'] = ['required', 'accepted'];
        } else {
            $rules['password'] = ['nullable', 'string', 'confirmed', 'min:8'];
            $rules['is_verified'] = ['sometimes', 'boolean'];
        }

        return $rules;
    }

    public function validationAttributes(): array
    {
        return [
            'name' => __('Name'),
            'email' => __('Email'),
            'phone' => __('Phone'),
            'password' => __('Password'),
            'gdpr_agreement' => __('legal.gdpr_agreement'),
        ];
    }
}
