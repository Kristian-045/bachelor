<?php

namespace App\Models\Concerns;

use App\Models\Group;
use App\Models\Permission;
use Illuminate\Support\Collection;

trait HasPermissions
{
    protected ?Collection $cachedGlobalPermissions = null;

    protected array $cachedGroupPermissions = [];

    protected bool $groupPermissionsPreloaded = false;

    protected array $cachedCanPerform = [];

    protected array $cachedCanPerformOnAnyGroup = [];

    public function canPerform(string $action, string $model_name, Group|int|null $group = null): bool
    {
        $groupId = $group instanceof Group ? $group->id : $group;
        $key = "{$action}_{$model_name}_".($groupId ?? 'null');
        if (isset($this->cachedCanPerform[$key])) {
            return $this->cachedCanPerform[$key];
        }

        return $this->cachedCanPerform[$key] = ($this->can("{$action}_{$model_name}_global") ||
            $this->can("{$action}_{$model_name}_group", $group));
    }

    public function getGlobalPermissions(): Collection
    {
        if ($this->cachedGlobalPermissions !== null) {
            return $this->cachedGlobalPermissions;
        }

        $this->cachedGlobalPermissions = Permission::scope('global')
            ->whereHas('roles.users', fn ($q) => $q->where('users.id', $this->id))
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

    private function preloadGroupPermissions(): void
    {
        if ($this->groupPermissionsPreloaded) {
            return;
        }

        $roles = $this->roles()->with(['permissions' => function ($query) {
            $query->scope('group');
        }])->get();

        foreach ($roles as $role) {
            $groupId = $role->pivot->group_id;
            $newPermissions = $role->permissions->pluck('code');

            if (isset($this->cachedGroupPermissions[$groupId])) {
                $this->cachedGroupPermissions[$groupId] = $this->cachedGroupPermissions[$groupId]->merge($newPermissions)->unique();
            } else {
                $this->cachedGroupPermissions[$groupId] = $newPermissions;
            }
        }

        $this->groupPermissionsPreloaded = true;
    }

    public function getGroupPermission(Group|int $group)
    {
        $this->preloadGroupPermissions();

        $groupId = $group instanceof Group ? $group->id : $group;

        return $this->cachedGroupPermissions[$groupId] ?? collect();
    }

    public function getGroupsWithPermission(string $code): array
    {
        $this->preloadGroupPermissions();

        $groupIds = [];
        foreach ($this->cachedGroupPermissions as $groupId => $permissions) {
            if ($permissions->contains($code)) {
                $groupIds[] = $groupId;
            }
        }

        return $groupIds;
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
        $this->preloadGroupPermissions();
        $code = "{$action}_{$model_name}_group";

        foreach ($this->cachedGroupPermissions as $permissions) {
            if ($permissions->contains($code)) {
                return $this->cachedCanPerformOnAnyGroup[$key] = true;
            }
        }

        return $this->cachedCanPerformOnAnyGroup[$key] = false;
    }
}
