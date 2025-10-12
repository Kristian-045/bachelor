<?php

use App\Models\Group;
use Livewire\Volt\Component;
use function Livewire\Volt\{state};

state([
    'groups' => Group::visibleTo(Auth::user())->get()
]);

?>

<div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2">
    @foreach($groups as $group)
        <div wire:key="{{$group->id}}">
            {{$group->name}}
        </div>
    @endforeach
</div>
