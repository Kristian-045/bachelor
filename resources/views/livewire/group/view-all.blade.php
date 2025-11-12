<?php

use App\Models\Group;
use Livewire\Volt\Component;
use function Livewire\Volt\{layout, state};

state([
    'groups' => Group::visibleTo(Auth::user())->get()
]);

?>

<div class="box-padding ">
    <div class="flex flex-wrap gap-5 items-center mb-4">
        <flux:heading class="text-xl">{{__('Groups')}}</flux:heading>
        @if(auth()->user()?->can('create_group_global'))
            <div class="">
                <flux:button href="{{route('group.create')}}" wire:navigate.hover>
                    {{__('Create new group')}}
                </flux:button>
            </div>
        @endif
    </div>

    <div class="grid xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-5">
        @foreach($groups as $group)
            <livewire:components.group.group-card :group="$group"/>
        @endforeach
    </div>
</div>
