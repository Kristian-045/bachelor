<?php

use App\Models\Group;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new
class extends Component {

}; ?>
<div class="grid gap-6" data-test="home-page">
    <div class="box-padding">
        <livewire:components.universal.show-cards
            :model="\App\Models\SportField::class"
            :title="__('Our sport fields')"
            :item_count="4"/>
    </div>
    <div class="box-padding">
        <livewire:components.universal.show-cards
            :model="\App\Models\Group::class"
            :title="__('Our groups')"
            :item_count="4"/>
    </div>
</div>
