<?php

use function Livewire\Volt\{state};

state([
    'group'
]);

?>

<div>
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
</div>
