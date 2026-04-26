<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuestRequest extends FormRequest
{
    protected ?int $guestId = null;

    public function setGuestId(?int $id): self
    {
        $this->guestId = $id;

        return $this;
    }

    public function rules(): array
    {
        $isUpdate = $this->guestId !== null || $this->route('guest') !== null;
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'name' => [
                $required,
                'string',
                'max:255',
            ],

            'email' => [
                $required,
                'email',
                'max:255',
            ],

            'phone' => [
                $required,
                'string',
                'min:6',
                'max:32',
                'regex:/^[+]?[\d\s\-\/\(\)]+$/',
            ],

            'gdpr_agreement' => Rule::when(!$isUpdate, ['required', 'accepted']),
        ];
    }

    public function bodyParameters(): array
    {
        $isPost = $this->isMethod('POST');

        return [
            'name' => [
                'description' => 'The full name of the guest.',
                'example' => 'John Doe',
                'required' => $isPost,
            ],
            'email' => [
                'description' => 'The email address of the guest.',
                'example' => 'john.doe@example.com',
                'required' => $isPost,
            ],
            'phone' => [
                'description' => 'The contact phone number.',
                'example' => '+420123456789',
                'required' => $isPost,
            ],
            'gdpr_agreement' => [
                'description' => 'Must be true for new guests.',
                'example' => true,
                'required' => $isPost,
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'email' => __('email'),
            'phone' => __('phone'),
            'gdpr_agreement' => __('legal.gdpr_agreement'),
        ];
    }
}
