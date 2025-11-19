<?php

namespace App\Models\Concerns;

use App\Models\Group;
use App\Models\Permission;
use Illuminate\Support\Collection;

trait HasPermissions
{
    public function canPerform(string $action, string $model_name, ?Group $group = null): bool{
        return $this->can("{$action}_{$model_name}_global") ||
            $this->can("{$action}_{$model_name}_group", $group);
    }

    public function getGlobalPermissions(): Collection
    {
        return Permission::scope('global')
            ->whereHas('roles.users', function ($query) {
                $query->where('users.id', $this->id);
            })->get()->pluck('code');
    }

    public function getGlobalPermission_ids(): array
    {
        return Permission::scope('global')
            ->whereHas('roles.users', function ($query) {
                $query->where('users.id', $this->id);
            })->get()->pluck('id')->toArray();
    }
    public function getGroupPermission(Group $group)
    {
        return $this->roles()->wherePivot('group_id', $group->id)->first()
            ?->permissions()->scope('group')
            ->get()->pluck('code');
    }
}
