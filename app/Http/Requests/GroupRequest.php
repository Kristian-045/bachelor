<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'form_data.name' => 'required|string|max:255',
            'form_data.image' => 'nullable|image|max:4096',
            'form_data.is_public' => 'boolean',
            'form_data.description' => 'nullable|string',
            'form_data.rules' => 'nullable|string',
            'contact_data.name' => 'nullable|string|max:255',
            'contact_data.email' => 'nullable|email|max:255',
            'contact_data.phone' => 'nullable|string|max:20',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'form_data.name' => __('name'),
            'form_data.image' => __('image'),
            'form_data.is_public' => __('is_public'),
            'form_data.description' => __('description'),
            'form_data.rules' => __('rules'),
            'contact_data.name' => __('contact name'),
            'contact_data.email' => __('contact email'),
            'contact_data.phone' => __('contact phone'),
            ];
    }
}
