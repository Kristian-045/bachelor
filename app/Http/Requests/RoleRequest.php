<?php

namespace App\Http\Requests;

use App\Http\Requests\Validators\ValidatePermissionScope;
use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'group_id' => 'required|exists:groups,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'default' => 'boolean',
            'permission_ids' => 'array',
            'permission_ids.*' => 'exists:permissions,id|distinct',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name'=>__('name'),
            'description'=>__('description'),
            'default'=>__('default'),
        ];
    }

    public function after(): array
    {
         return [
            new ValidatePermissionScope(),
        ];
    }
}
