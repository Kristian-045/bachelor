<?php

use App\Models\Group;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new
class extends Component {

}; ?>
<div class="grid gap-6">
    <div class="box-padding">
        <livewire:components.universal.show-cards
            :query_class="\App\Queries\SportFieldQuery::class"
            route="sport-field"
            :title="__('Our sport fields')"
            :item_count="4"/>
    </div>
    <div class="box-padding">
        <livewire:components.universal.show-cards
            :query_class="\App\Queries\GroupQuery::class"
            route="group"
            :title="__('Our groups')"
            :item_count="4"/>
    </div>
</div>
