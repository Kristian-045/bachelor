<?php

use function Livewire\Volt\{state};

state([
    'item',
    'route'
]);

?>

<div>
    <a href="{{route($route.'.view',$item->id)}}" wire:navigate.hover>
        <x-card wire:key="{{$item->id}}" class="border h-full" hoverable>
            @if($item->image_url)
                <img src="{{asset('storage/'.$item->image_url)}}" alt="item image"
                     class="aspect-3/2 w-full object-cover rounded-lg">
            @else
                <div class="bg-zinc-100  dark:bg-zinc-600 rounded-lg">
                    <flux:icon.photo class="aspect-3/2 h-auto w-full stroke-[0.5px] text-zinc-500 dark:text-zinc-200"/>
                </div>
            @endif
            <flux:heading class="text-[20px] text-center py-2">{{$item->name}}</flux:heading>
            <flux:text class="text-sm line-clamp-2">{{$item->description}}</flux:text>
        </x-card>
    </a>
</div>
