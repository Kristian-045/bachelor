<?php

use App\Models\Group;
use Livewire\Volt\Component;
use function Livewire\Volt\{layout, state};

state([
    'groups' => Group::visibleTo(Auth::user())->get()
]);

?>

<div>
    @if(auth()->user()?->can('create_group_global'))
        <div class="pb-4">
            <flux:button href="{{route('group.create')}}" wire:navigate.hover>
                create new group
            </flux:button>
        </div>
    @endif

    <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2">

        @foreach($groups as $group)
            <a href="{{route('group.view',$group->id)}}" wire:navigate.hover>
                <div wire:key="{{$group->id}}">
                    {{$group->name}}
                </div>
            </a>
        @endforeach
    </div>
</div>
