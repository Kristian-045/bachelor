<?php

use App\Models\Group;
use Livewire\Volt\Component;
use function Livewire\Volt\{layout, state};

state([
]);

?>

<div class="box-padding ">

    <livewire:components.universal.show-cards
        :query_class="\App\Queries\GroupQuery::class"
        route="group"
        :title="__('Groups')"
        :item_count="12"
        :pagination="true"/>
</div>
