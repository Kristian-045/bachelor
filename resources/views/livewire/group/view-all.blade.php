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
            <a href="{{route('group.view',$group->id)}}" wire:navigate.hover>
                <x-card wire:key="{{$group->id}}" class="border h-full" hoverable>
                    @if($group->image_url)
                        <img src="{{asset('storage/'.$group->image_url)}}" alt="group image"
                             class="aspect-3/2 w-full object-cover rounded-lg">
                    @else
                        <div class="bg-zinc-100  dark:bg-zinc-600 rounded-lg">
                            <flux:icon.photo class="aspect-3/2 h-auto w-full stroke-[0.5px] text-zinc-500 dark:text-zinc-200"/>
                        </div>
                    @endif
                    <flux:heading class="text-[20px] text-center py-2">{{$group->name}}</flux:heading>
                    <flux:text class="text-sm line-clamp-2">{{$group->description}}</flux:text>
                </x-card>
            </a>
        @endforeach
    </div>
</div>
