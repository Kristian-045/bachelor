<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Traits\HasForm;
use App\Models\Group;
use App\Models\Role;
use App\Services\RoleService;
use Livewire\Attributes\Locked;
use Livewire\Form;

class RoleForm extends Form
{
    use HasForm;

    #[Locked]
    public int $group_id;

    public ?string $name = null;

    public ?string $description = null;

    public bool $default = false;

    public array $permissions = [];

    public array $permission_ids = [];

    public function setDefaults(Group $group, ?array $permissionModels, ?Role $role): void
    {
        $this->resetErrorBag();

        $this->group_id = $group->id;
        $this->default = false;
        $this->permissions = [];
        if ($role && $role->exists) {
            $role->load('permissions');
        }
        $this->fillFromRole($role, $permissionModels);
    }

    public function store(): ActionResult
    {
        $service = app(RoleService::class);
        $this->permission_ids = $this->permissionIds();

        return remapValidationErrors(fn () => $service->store($this->all()));
    }

    public function update(Role $role): ActionResult
    {
        $service = app(RoleService::class);
        $this->permission_ids = $this->permissionIds();

        return remapValidationErrors(fn () => $service->update($role, $this->all()));
    }

    private function permissionIds(): array
    {
        return collect($this->permissions)
            ->flatten()
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function fillFromRole(?Role $role, array $permissionModels): void
    {
        $this->name = $role?->name;
        $this->description = $role?->description;
        $this->default = $role?->default ?? false;

        $rolePermissions = $role?->permissions->pluck('id')->flip() ?? collect();

        foreach ($permissionModels as $model => $actions) {
            foreach ($actions as $action => $permissions) {

                $selected = 0;

                foreach ($permissions as $permission) {
                    if ($rolePermissions->has($permission['id'])) {
                        $selected = $permission['id'];
                        break;
                    }
                }

                $this->permissions[$model][$action] = $selected;
            }
        }
    }
}
