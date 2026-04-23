<?php

namespace App\Http\Requests\Validators;

use App\Models\Permission;
use Illuminate\Validation\Validator;

class ValidatePermissionScope
{
    public function __invoke(Validator $validator): void
    {
        $permissionIds = $validator->getData()['permission_ids'] ?? [];

        if (empty($permissionIds)) {
            return;
        }

        $permissions = Permission::whereIn('id', $permissionIds)->get();

        $groups = $permissions->groupBy(fn ($p) => "{$p->action}_{$p->model}");

        foreach ($groups as $key => $group) {
            $scopes = $group->pluck('scope')->unique();

            if ($scopes->contains('global') && $scopes->contains('group')) {
                $validator->errors()->add(
                    'permission_ids',
                    __('Permissions for :key cannot have both group and global scope.', ['key' => $key])
                );
            }
        }
    }
}
