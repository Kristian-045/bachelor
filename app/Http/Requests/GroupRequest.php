<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GroupRequest extends FormRequest
{
    protected ?int $groupId = null;

    public function setGroupId(?int $id): self
    {
        $this->groupId = $id;
        return $this;
    }

    public function rules(): array
    {
        return [
            'form_data.name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('groups', 'name')->ignore($this->groupId)->wherenull('deleted_at')
            ],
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
