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
        $isUpdate = $this->groupId !== null || $this->route('group') !== null;
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'name' => [
                $required,
                'string',
                'max:255',
                Rule::unique('groups', 'name')->ignore($this->groupId ?? $this->route('group'))->wherenull('deleted_at'),
            ],
            'image' => 'nullable|image|max:4096',
            'is_public' => 'boolean',
            'description' => 'nullable|string',
            'contact_information.name' => 'nullable|string|max:255',
            'contact_information.email' => 'nullable|email|max:255',
            'contact_information.phone' => [
                'nullable',
                'string',
                'min:6',
                'max:32',
                'regex:/^[+]?[\d\s\-\/\(\)]+$/',
            ],
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'image' => __('image'),
            'is_public' => __('is_public'),
            'description' => __('description'),
            'contact_information.name' => __('contact name'),
            'contact_information.email' => __('contact email'),
            'contact_information.phone' => __('contact phone'),
        ];
    }
}
