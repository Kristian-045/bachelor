<?php

use App\Models\Group;
use App\Models\Role;
use Livewire\Volt\Component;

new class extends Component {

    public Group $group;

    public function mount(Group $group)
    {
        $this->group = $group->load('roles');
    }

};
?>

<flux:dropdown class="w-full" position="bottom" align="start">
    <flux:button class="w-full cursor-pointer" icon:trailing="chevron-down">
        {{__('Manage roles')}}
    </flux:button>
    <flux:menu class="lg:w-[260px] md:w-[calc(50%-var(--spacing)*6)] w-[calc(100%-var(--spacing)*6)] ">
        <flux:menu.item href="{{route('group.role.create',$group->id)}}" icon="plus-circle" icon:variant="outline">
            {{__('Add new role')}}
        </flux:menu.item>
        <flux:menu.separator/>
        @foreach($group->roles as $role)
            <flux:menu.item
                href="{{route('group.role.edit',[$group->id,$role->id])}}"
                icon="pencil-square"
                icon:variant="outline">
                {{__('Edit')}}: {{$role->name}}
            </flux:menu.item>
        @endforeach
    </flux:menu>
</flux:dropdown>
