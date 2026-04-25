<?php

namespace App\Http\Requests;

use App\Http\Requests\Validators\ValidatePermissionScope;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    protected ?int $roleId = null;

    protected ?int $groupId = null;

    public function setRoleId(?int $id): self
    {
        $this->roleId = $id;

        return $this;
    }

    public function setGroupId(?int $id): self
    {
        $this->groupId = $id;

        return $this;
    }

    public function rules(): array
    {
        $isUpdate = $this->roleId !== null || $this->route('role') !== null;
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'group_id' => [
                $required,
                'exists:groups,id',
                Rule::in([$this->groupId ?? $this->group_id]),
            ],
            'name' => [
                $required,
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('group_id', $this->groupId ?? $this->group_id)
                    ->ignore($this->roleId ?? $this->route('role')),
            ],
            'description' => 'nullable|string|max:1000',
            'default' => 'boolean',
            'permission_ids' => 'array',
            'permission_ids.*' => 'exists:permissions,id|distinct',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'name' => __('name'),
            'description' => __('description'),
            'default' => __('default'),
        ];
    }

    public function after(): array
    {
        return [
            new ValidatePermissionScope,
        ];
    }
}
