<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Traits\HasForm;
use App\Models\Group;
use App\Models\Role;
use App\Services\RoleService;
use Livewire\Form;

class RoleForm extends Form
{
    use HasForm;

    public ?string $name = null;
    public ?string $description = null;
    public bool $default = false;

    public array $selectedGroups = [];


    public function setDefaults(?array $permissionModels,?Role $role): void
    {
        $this->default = false;
        $this->selectedGroups = [];
        if ($role) {
            $role->load('permissions');
            $this->fillFromRole($role, $permissionModels);
        }
    }


    public function store(Group $group): ActionResult
    {
        $service = app(RoleService::class);

        return remapValidationErrors(fn() => $service->store(
            [
                'group_id' => $group->id,
                'name' => $this->name,
                'description' => $this->description,
                'default' => $this->default,
            ],
            $this->permissionIds()
        )
        );
    }

    public function update(Role $role): ActionResult
    {
        $service = app(RoleService::class);

        return remapValidationErrors(fn() => $service->update(
            $role,
            [
                'group_id' => $role->group_id,
                'name' => $this->name,
                'description' => $this->description,
                'default' => $this->default,
            ],
            $this->permissionIds()
        )
        );
    }

    private function permissionIds(): array
    {
        return collect($this->selectedGroups)
            ->flatten()
            ->filter()
            ->map(fn($id) => (int)$id)
            ->all();
    }

    public function fillFromRole(Role $role, array $permissionModels): void
    {
        $this->name = $role->name;
        $this->description = $role->description;
        $this->default = $role->default;

        $rolePermissions = $role->permissions->pluck('id')->flip();

        foreach ($permissionModels as $model => $actions) {
            foreach ($actions as $action => $permissions) {

                $selected = 0;

                foreach ($permissions as $permission) {
                    if ($rolePermissions->has($permission['id'])) {
                        $selected = $permission['id'];
                        break;
                    }
                }

                $this->selectedGroups[$model][$action] = $selected;
            }
        }
    }

}
