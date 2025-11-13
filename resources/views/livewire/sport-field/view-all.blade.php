<?php

use Livewire\Volt\Component;

new class extends Component
{

}
?>
<div class="box-padding">
    <livewire:components.universal.show-cards
        :model="\App\Models\SportField::class"
        :title="__('Sport fields')"
        :item_count="12"
        :pagination="true"
        />
</div>
