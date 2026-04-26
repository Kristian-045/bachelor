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

    protected function prepareForValidation(): void
    {
        $isUpdate = $this->updatingId !== null || $this->route('user') !== null;
        $user = $this->route('user');

        if ($isUpdate && ! $user && $this->updatingId) {
            $user = User::find($this->updatingId);
        }

        if ($isUpdate && $user) {
            $this->mergeIfMissing([
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ]);
        }
    }

    public function rules(): array
    {
        $isUpdate = $this->updatingId !== null || $this->isMethod('put') || $this->isMethod('patch');
        $required = $isUpdate ? 'sometimes' : 'required';

        $rules = [
            'name' => [
                $required,
                'string',
                'max:255',
            ],
            'email' => [
                $required,
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class, 'email')->ignore($this->updatingId),
            ],
            'phone' => [
                $required,
                'string',
                'min:6',
                'max:32',
                'regex:/^[+]?[\d\s\-\/\(\)]+$/',
            ],
        ];

        if ($this->updatingId === null) {
            $rules['password'] = ['required', 'string', 'confirmed', 'min:8'];
            $rules['password_confirmation'] = ['required', 'string'];
            $rules['device_name'] = ['nullable', 'string'];
            $rules['gdpr_agreement'] = ['required', 'accepted'];
        } else {
            $rules['password'] = ['nullable', 'string', 'confirmed', 'min:8'];
            $rules['is_verified'] = ['sometimes', 'boolean'];
        }

        return $rules;
    }

    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'The full name of the user.',
                'example' => 'John Doe',
            ],
            'email' => [
                'description' => 'The unique email address of the user.',
                'example' => 'john.doe@example.com',
            ],
            'phone' => [
                'description' => 'The contact phone number.',
                'example' => '+420123456789',
                'required' => true,
            ],
            'password' => [
                'description' => 'The user password (min 8 characters).',
                'example' => 'secret123',
            ],
            'password_confirmation' => [
                'description' => 'Must match the password.',
                'example' => 'secret123',
            ],
            'device_name' => [
                'description' => 'A name for the user device (used for tokens).',
                'example' => 'MacBook Pro',
            ],
            'gdpr_agreement' => [
                'description' => 'User must agree to GDPR terms.',
                'example' => true,
            ],
            'is_verified' => [
                'description' => 'Whether the user email is manually marked as verified.',
                'example' => true,
            ],
        ];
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
