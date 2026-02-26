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
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('groups', 'name')->ignore($this->groupId)->wherenull('deleted_at')
            ],
            'image' => 'nullable|image|max:4096',
            'is_public' => 'boolean',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'contact_information.name' => 'nullable|string|max:255',
            'contact_information.email' => 'nullable|email|max:255',
            'contact_information.phone' => 'nullable|string|max:20',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'image' => __('image'),
            'is_public' => __('is_public'),
            'description' => __('description'),
            'rules' => __('rules'),
            'contact_information.name' => __('contact name'),
            'contact_information.email' => __('contact email'),
            'contact_information.phone' => __('contact phone'),
            ];
    }
}
