<?php

namespace App\Models\Concerns;

use App\Models\Group;
use App\Models\Permission;
use Illuminate\Support\Collection;

trait HasPermissions
{
    protected ?Collection $cachedGlobalPermissions = null;
    protected array $cachedGroupPermissions = [];
    protected array $cachedCanPerform = [];
    protected array $cachedCanPerformOnAnyGroup = [];

    public function canPerform(string $action, string $model_name, ?Group $group = null): bool
    {
        $key = "{$action}_{$model_name}_" . ($group?->id ?? 'null');
        if (isset($this->cachedCanPerform[$key])) {
            return $this->cachedCanPerform[$key];
        }

        return $this->cachedCanPerform[$key] = $this->can("{$action}_{$model_name}_global") ||
            $this->can("{$action}_{$model_name}_group", $group);
    }

    public function getGlobalPermissions(): Collection
    {
        if ($this->cachedGlobalPermissions !== null) {
            return $this->cachedGlobalPermissions;
        }

        $this->cachedGlobalPermissions = Permission::scope('global')
            ->whereHas('roles.users', fn($q) => $q->where('users.id', $this->id))
            ->get()
            ->pluck('code');

        return $this->cachedGlobalPermissions;
    }

    public function getGlobalPermission_ids(): array
    {
        return Permission::scope('global')
            ->whereHas('roles.users', function ($query) {
                $query->where('users.id', $this->id);
            })
            ->get()
            ->pluck('id')->toArray();
    }

    public function getGroupPermission(Group $group)
    {
        if (isset($this->cachedGroupPermissions[$group->id])) {
            return $this->cachedGroupPermissions[$group->id];
        }

        $permissions = $this->roles()
            ->wherePivot('group_id', $group->id)
            ->first()?->permissions()
            ->scope('group')
            ->get()
            ->pluck('code');

        return $this->cachedGroupPermissions[$group->id] = $permissions;
    }


    public function canPerformOnAnyGroup(string $action, string $model_name): bool
    {
        $key = "{$action}_{$model_name}";
        if (isset($this->cachedCanPerformOnAnyGroup[$key])) {
            return $this->cachedCanPerformOnAnyGroup[$key];
        }

        // Check global permission first
        if ($this->can("{$action}_{$model_name}_global")) {
            return $this->cachedCanPerformOnAnyGroup[$key] = true;
        }

        // Check group permissions: does the user have this permission in at least one group
        return $this->cachedCanPerformOnAnyGroup[$key] = $this->roles()
            ->whereHas('permissions', function ($query) use ($action, $model_name) {
                $query->scope('group')
                    ->where('code', "{$action}_{$model_name}_group");
            })
            ->exists();
    }
}
