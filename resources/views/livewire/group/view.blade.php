<?php

use App\Models\Group;
use Livewire\Volt\Component;
use function Livewire\Volt\{mount, state};

state([
    'group' => Group::class
]);

mount(function (Group $group) {
    $this->group = $group->load('roles.permissions');
});

?>

<div class="">
    <h1 class="text-3xl first-letter:uppercase">{{$group->name}}</h1>
    <div>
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
        @foreach($group->roles as $role)
            <div>
                {{--                <p>{{$role->name}}</p>--}}
                {{--                <div>--}}
                {{--                    @foreach($role->permissions as $permission)--}}
                {{--                        <p>{{$permission->name}}</p>--}}
                {{--                    @endforeach--}}
                {{--                </div>--}}
            </div>

        @endforeach
    </div>
</div>
