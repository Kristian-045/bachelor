<?php

use App\Models\Group;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new
#[Layout('components.layouts.sidebar')]
class extends Component {
    use Toast;

    public Group $group;

    public function mount(Group $group): void
    {
    }

}; ?>

<div>
    <x-slot:sidebar>
        <h1 class="text-3xl first-letter:uppercase pb-4">{{$group->name}}</h1>
        <div class="gap-2 grid lg:grid-cols-1 md:grid-cols-2">
            @can('update', $group)
                <flux:button href="{{route('group.edit',$group)}}" wire:navigate>
                    {{__('Edit group information')}}
                </flux:button>
            @endcan
            @can('manage_users',$group)
                <livewire:group.manage-users :group="$group"/>
            @endcan
            @can('manage_roles',$group)
                <flux:dropdown class="w-full" position="bottom" align="start">
                    <flux:button class="w-full" icon:trailing="chevron-down">
                        {{__('Manage roles')}}
                    </flux:button>
                    <flux:menu class="lg:w-[260px]">
                        <flux:menu.item href="{{route('group.role.create',$group->id)}}" icon="plus-circle">
                            {{__('Add new role')}}
                        </flux:menu.item>
                        <flux:menu.separator/>
                        @foreach($group->roles as $role)
                            <flux:menu.item
                                href="{{route('group.role.edit',[$group->id,$role->id])}}"
                                icon="pencil-square">
                                {{__('Edit')}}: {{$role->name}}
                            </flux:menu.item>
                        @endforeach
                    </flux:menu>
                </flux:dropdown>
            @endcan
        </div>
    </x-slot:sidebar>
    <x-slot:content>
        <p>{{json_encode($group)}}</p>
    </x-slot:content>
</div>
