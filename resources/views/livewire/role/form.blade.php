<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Services\RoleService;
use Livewire\Volt\Component;
use function Livewire\Volt\{layout, state};

new class extends Component {
    use \Mary\Traits\Toast;

    public Group $group;
    public ?Role $role;
    public ?int $id = null;
    public array $permissionSections;
    public array $selectedGroups = [];
    public string $name = '';
    public bool $default = false;
    public string $description = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'default' => 'boolean',
        ];
    }

    public function mount(Group $group, ?Role $role): void
    {
        $this->permissionSections = Permission::all()->groupBy(['section', 'action'])
            ->sortByDesc(fn($actionsByAction) => count($actionsByAction))
            ->map(function ($actionsByAction) {
                return collect($actionsByAction)->map(function ($permissions, $action) {
                    return collect($permissions)
                        ->sortByDesc('scope')
                        ->values()
                        ->toArray();
                });
            })->toArray();

        $this->id = $role?->id;
        if ($role && $role->exists) {
            $role->load('permissions');
            $this->name = $role->name;
            $this->default = $role->default;
        }

        $this->setPermissions();
    }

    public function setPermissions(): void
    {
        $role_permissions = [];
        if ($this->id) {
            $role_permissions = $this->role->permissions->pluck('id')->toArray();
            $role_permissions = array_flip($role_permissions);
        }

        foreach ($this->permissionSections as $section => $permissionsByAction) {
            foreach ($permissionsByAction as $action => $permissions) {

                $is_role_selected = false;
                foreach ($permissions as $index => $permission) {

                    if (isset($role_permissions[$permission['id']])) {
                        $is_role_selected = true;
                        $this->selectedGroups[$section][$action] = $permission['id'];
                    }
                    //translate permission scope
                    $this->permissionSections[$section][$action][$index]['scope'] = __('role.' . $permission['scope']);
                }
                if (!$is_role_selected) {
                    $this->selectedGroups[$section][$action] = 0;
                }
            }
        }
    }

    public function save(): void
    {
        $this->validate($this->rules());

        $data = [
            'group_id' => $this->group->id,
            'name' => $this->name,
            'description' => $this->description,
            'default' => $this->default,
        ];

        $permission_ids = collect($this->selectedGroups)
            ->flatten(1)
            ->reject(fn($id) => $id === 0 || $id === '0')
            ->map(fn($id) => (int)$id)
            ->all();

        $result = $this->id
            ? RoleService::update($this->role, $data, $permission_ids)
            : RoleService::create($data, $permission_ids);
        $this->toast(...$result->toToast());
    }

    public function delete(): void
    {
        if ($this->id) {
            $result = RoleService::delete($this->role);
            $this->toast(...$result->toToast());
        }
    }
}
?>

<div class="box-padding">

    <div class="flex flex-col items-center">
        <div class="w-full max-w-[930px] mb-5 flex justify-between">
            <flux:heading size="xl">
                @if($id)
                    {{__('Edit role')}}: {{$name}}
                @else
                    {{__('Create role')}}
                @endif
            </flux:heading>
            @if($id)
                <flux:button icon:trailing="trash" icon:variant="outline" wire:click="delete()"
                             variant="danger" class="">
                    {{__('Delete')}}
                </flux:button>
            @endif
        </div>
        <form wire:submit="save()" class="flex flex-col gap-y-6 w-full max-w-[930px]">
            <x-card class="grid md:grid-cols-2 gap-6 w-full">
                <div class="flex gap-6 items-start">
                    <flux:input
                        wire:model="name"
                        :label="__('Name')"
                        type="text"
                        required
                        :placeholder="__('Administrator')"
                    />
                    <flux:field
                        class="shrink w-[80px]">
                        <flux:label>{{__('Default')}}</flux:label>
                        <flux:switch wire:model="default"/>
                    </flux:field>
                </div>
                <flux:input
                    wire:model="description"
                    :label="__('Description')"
                    type="text"
                    :placeholder="__('Description')"
                />
            </x-card>
            <div class="md:col-span-2 ">
                <flux:heading size="xl" class="text-center">{{__('Permissions')}}</flux:heading>
            </div>

            <div class="grid gap-6 w-full">
                @foreach($permissionSections as $section => $permission_section)
                    <div class="w-full">
                        <x-card class="flex flex-col gap-y-3 ">
                            <flux:heading size="lg" class="text-center">{{__('role.'.$section)}}</flux:heading>
                            @foreach($permission_section as $action=>$permissions)
                                <div wire:key="action-{{ $action }}">
                                    <flux:separator class="mb-3"/>
                                    <div class="flex flex-wrap justify-between gap-y-2 gap-x-5 items-center">
                                        <flux:text class="">{{__('role.'.$action)}}</flux:text>
                                        <x-mary-group
                                            wire:model="selectedGroups.{{ $section }}.{{$action}}"
                                            :options="[[
                                                'scope'=>__('role.none'),
                                                'id'=>0,
                                                ],...$permissions]"
                                            option-label="scope"
                                        />
                                    </div>
                                </div>
                            @endforeach
                        </x-card>
                    </div>
                @endforeach
                <div class="md:col-span-2 flex justify-center">
                    <flux:button variant="primary" type="submit" class="max-w-[500px]  w-full ">
                        @if($id)
                            {{ __('Edit') }}
                        @else
                            {{ __('Create') }}
                        @endif
                    </flux:button>
                </div>
            </div>
        </form>

    </div>
</div>
