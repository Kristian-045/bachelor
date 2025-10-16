<?php

use App\Models\Group;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Group $group;

    public function mount(Group $group): void
    {
        $this->group = $group;
    }

}; ?>

<div class="">
    <h1 class="text-3xl first-letter:uppercase">{{$group->name}}</h1>
    <div>
        @can('update', $group)
            <flux:button href="{{route('group.edit',$group)}}" wire:navigate>
                {{__('Edit group information')}}
            </flux:button>
        @endcan

        @can('manage_users',$group)
            {{--            <flux:modal.trigger name="manage-users">--}}
            {{--                <flux:button>--}}
            {{--                    {{__('Manage users')}}--}}
            {{--                </flux:button>--}}
            {{--            </flux:modal.trigger>--}}

            <livewire:group.manage-users :group="$group"></livewire:group.manage-users>
        @endcan
        @can('see_roles',$group)
            <flux:dropdown class="" position="bottom" align="start">
                <flux:button icon:trailing="chevron-down">Manage roles</flux:button>
                <flux:menu class="w-[220px]">
                    <flux:menu.item href="{{route('group.role.create',$group->id)}}" icon="plus-circle">Add new role
                    </flux:menu.item>
                    <flux:menu.separator/>
                    @foreach($group->roles as $role)
                        <flux:menu.item href="{{route('group.role.edit',[$group->id,$role->id])}}"
                                        icon="pencil-square">Edit: {{$role->name}}</flux:menu.item>
                    @endforeach
                </flux:menu>
            </flux:dropdown>
        @endcan
        <div>
            {{json_encode($group)}}
        </div>
    </div>
</div>
