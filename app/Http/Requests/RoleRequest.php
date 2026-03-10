<?php

namespace App\Http\Requests;

class RoleRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'default' => 'boolean',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'reason' => __('reason'),
        ];
    }

    public function after(): array
    {
        return [
        ];
    }
}
