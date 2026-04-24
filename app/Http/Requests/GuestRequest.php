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
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'gdpr_agreement' => Rule::when($this->guestId === null, ['required', 'accepted']),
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
