<?php

use App\Livewire\Forms\RoleForm;
use App\Models\Group;
use App\Models\Permission;
use App\Models\Role;
use App\Services\RoleService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use function Livewire\Volt\{layout, state};

new class extends Component {


    public Group $group;
    public ?Role $role;
    public array $permissionModels = [];
    public RoleForm $form_data;
    public bool $is_creating = true;

    public function mount(Group $group, ?Role $role): void
    {
        if ($role && $role->exists) {
            $this->is_creating = false;
        }
        $user_global_permissions = auth()->user()->getGlobalPermissions();

        $this->permissionModels = Permission::whereIn('code', $user_global_permissions)
            ->orWhere('scope', 'group')
            ->get()
            ->groupBy(['model', 'action'])
            ->map(fn($actions) => $actions->map(fn($permissions) => $permissions->sortByDesc('scope')->values()))
            ->toArray();

        $this->form_data->setDefaults($group, $this->permissionModels, $role);
    }

    public function save(): void
    {
        $result = $this->is_creating
            ? $this->form_data->store()
            : $this->form_data->update($this->role);

        $result->dispatch();

        if ($result->isSuccess()) {
            $this->redirect(route('group.view', $result->data['group_id']), navigate: true);
        }
    }

    #[On('delete-role')]
    public function delete(): void
    {
        if ($this->role && $this->role->exists) {

            $result = app(RoleService::class)->destroy($this->role);

            $result->dispatch();
            if ($result->isSuccess()) {
                $this->redirect(route('group.view', $this->group), navigate: true);
            }
        }
    }
}
?>

<div class="box-padding mb-3">

    <div class="flex flex-col items-center">
        <div class="w-full max-w-[930px] mb-5 flex justify-between">
            <flux:heading size="xl">
                @if($is_creating)
                    {{__('Create role')}}
                @else
                    {{__('Edit role')}}: {{$role->name}}
                @endif
            </flux:heading>
            @if(!$is_creating)
                <div>
                    <x-universal.confirm-action
                        icon="o-trash"
                        event="delete-role"
                        :title="__('Delete role')"
                        :text="__('Do you really want to delete this role?')"
                        :buttonLabel="__('Delete role')"
                        buttonDataTest="delete-role-button"
                        confirmDataTest="confirm-delete-role-button"
                    />
                </div>
            @endif
        </div>
        <form wire:submit="save()" class="flex flex-col gap-y-6 w-full max-w-[930px]">
            <x-card class="grid md:grid-cols-2 gap-6 w-full">
                <div class="flex gap-6 items-start">
                    <flux:input
                        data-test="form_data-name"
                        wire:model="form_data.name"
                        :label="__('Name')"
                        type="text"
                        required
                        :placeholder="__('Administrator')"
                    />
                    <flux:field
                        class="shrink w-[80px] cursor-pointer">
                        <flux:label class="cursor-pointer">{{__('Default')}}</flux:label>
                        <flux:switch data-test="form_data-default" wire:model="form_data.default" :disabled="$role?->default" class="cursor-pointer"/>
                    </flux:field>
                </div>
                <flux:input
                    data-test="form_data-description"
                    wire:model="form_data.description"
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
                    <div @class([
                        'w-full',
                        'row-span-3' => count($permissionModel) > 5,
                        'row-span-2' => count($permissionModel) > 2 && count($permissionModel) <= 5
                    ])>
                        <x-card class="flex flex-col gap-y-3 ">
                            <flux:heading size="lg" class="text-center">{{__('role.'.$model)}}</flux:heading>
                            @foreach($permissionModel as $action=>$permissions)
                                <div wire:key="action-{{ $action }}">
                                    <flux:separator class="mb-3"/>
                                    <div
                                        class="flex flex-col lg:flex-row justify-between gap-y-2 gap-x-5 lg:items-center">
                                        <flux:text class="!text-black dark:!text-white font-medium">{{__('role.'.$action)}}</flux:text>
                                        <flux:radio.group wire:model="form_data.permissions.{{ $model }}.{{$action}}"
                                                          variant="segmented" class="p-0!">

                                            <flux:radio :label="__('role.none')" :value="0" class="cursor-pointer"/>
                                            @foreach($permissions as $permission)
                                                <flux:radio :label="__('role.'.$permission['scope'])"
                                                            data-test="radio-permission-{{$permission['id']}}"
                                                            :value="$permission['id']" class="cursor-pointer"/>
                                            @endforeach

                                        </flux:radio.group>
                                    </div>
                                </div>
                            @endforeach
                        </x-card>
                    </div>
                @endforeach

                <div class="md:col-span-2 flex justify-center">
                    <flux:button variant="primary" type="submit" class="max-w-[500px]  w-full " data-test="submit">
                        @if($is_creating)
                            {{ __('Create') }}
                        @else
                            {{ __('Edit') }}
                        @endif
                    </flux:button>
                </div>
            </div>
        </form>

    </div>
</div>
