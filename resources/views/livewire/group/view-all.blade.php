<?php

use App\Models\Group;
use Livewire\Volt\Component;
use function Livewire\Volt\{layout, state};

state([
]);

?>

<div class="box-padding ">
    <livewire:components.universal.show-cards
        :model="\App\Models\Group::class"
        :title="__('Groups')"
        :item_count="12"
        :pagination="true"/>
</div>
