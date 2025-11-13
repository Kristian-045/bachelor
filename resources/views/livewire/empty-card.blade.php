<?php

use function Livewire\Volt\{state};

state();

?>

<x-card>
    <div class="bg-zinc-100  dark:bg-zinc-600 rounded-lg">
        <flux:icon.photo
            class="aspect-3/2 h-auto w-full stroke-[0.5px] text-zinc-500 dark:text-zinc-200"/>
    </div>
    <flux:heading class="text-[20px] text-center pt-2">{{__('No data')}}</flux:heading>
</x-card>
