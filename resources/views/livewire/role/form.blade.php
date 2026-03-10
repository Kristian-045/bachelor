<?php

use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Services\RoleService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;
use function Livewire\Volt\{layout, state};

new class extends Component {
    use Toast;

    public Group $group;
    public ?Role $role;
    public ?int $id = null;
    public array $permissionModels;
    public array $selectedGroups = [];
    public string $name = '';
    public bool $default = false;
    public string $description = '';


    public function mount(Group $group, ?Role $role): void
    {
        $user_global_permissions = auth()->user()->getGlobalPermissions();

        $this->permissionModels = Permission::whereIn('code', $user_global_permissions)
            ->orWhere('scope', 'group')
            ->get()
            ->groupBy(['model', 'action'])
            ->map(fn($actions) => $actions->map(fn($permissions) => $permissions->sortByDesc('scope')->values()))
            ->toArray();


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
        $rolePermissions = $this->role?->permissions->pluck('id')->flip() ?? collect();

        foreach ($this->permissionModels as $model => $permissionsByAction) {
            foreach ($permissionsByAction as $action => $permissions) {

                $selected = 0;

                foreach ($permissions as $index => $permission) {

                    if ($rolePermissions->has($permission['id'])) {
                        $selected = $permission['id'];
                    }

                    $this->permissionModels[$model][$action][$index]['scope'] =
                        __('role.' . $permission['scope']);
                }

                $this->selectedGroups[$model][$action] = $selected;
            }
        }
    }

    public function save(): void
    {
        $data = [
            'group_id' => $this->group->id,
            'name' => $this->name,
            'description' => $this->description,
            'default' => $this->default,
        ];

        $permissionIds = collect($this->selectedGroups)
            ->flatten()
            ->filter()
            ->map(fn($id) => (int)$id)
            ->all();

        $service = app(RoleService::class);
        $result = $this->id
            ? $service->update($this->role, $data, $permission_ids)
            : $service->store($data, $permission_ids);

        $this->toast(...$result->toToast());

        if ($result->isSuccess()) {
            $this->redirect(route('group.view', $result->data['group_id']), navigate: true);
        }
    }

    public function delete(): void
    {
        if ($this->id) {
            $result = app(RoleService::class)->destroy($this->role);

            $this->toast(...$result->toToast());
            $this->redirect(route('group.view', $this->group), navigate: true);
        }
    }
}
?>

<div class="box-padding mb-3">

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
                        <flux:switch wire:model="default" :disabled="$default"/>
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

            <div class="grid md:grid-cols-2 gap-6 w-full">
                @foreach($permissionModels as $model => $permissionModel)
                    <div @class(['w-full','row-span-2'=>count($permissionModel) > 2])>
                        <x-card class="flex flex-col gap-y-3 ">
                            <flux:heading size="lg" class="text-center">{{__('role.'.$model)}}</flux:heading>
                            @foreach($permissionModel as $action=>$permissions)
                                <div wire:key="action-{{ $action }}">
                                    <flux:separator class="mb-3"/>
                                    <div
                                        class="flex flex-col lg:flex-row justify-between gap-y-2 gap-x-5 lg:items-center">
                                        <flux:text class="text-base-300">{{__('role.'.$action)}}</flux:text>
                                        <flux:radio.group wire:model="selectedGroups.{{ $model }}.{{$action}}"
                                                          variant="segmented">

                                            <flux:radio :label="__('role.none')" :value="0"/>
                                            @foreach($permissions as $permission)
                                                <flux:radio :label="$permission['scope']" :value="$permission['id']"/>
                                            @endforeach

                                        </flux:radio.group>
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
