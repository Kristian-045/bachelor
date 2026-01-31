<?php

use App\Models\ReservationTemplate;
use Livewire\Volt\Component;

new class extends Component {
    public array $filter = [];
    public bool $modal = false;

    public function mount(array $filter): void
    {
    }

}
?>
<div class="w-full">
    @can('show-manage',[ReservationTemplate::class, $filter])
        <x-mary-modal wire:model="modal" without-trap-focus
                      box-class="md:w-[1000px] max-w-200!">
            <flux:heading class="pb-4" size="xl">{{__('Manage reservation templates')}}</flux:heading>
            <livewire:components.table.reservation-template-table :filter="$filter"/>
        </x-mary-modal>

        <flux:button @click="$wire.modal = true" class="w-full">
            {{__('Manage reservation templates')}}
        </flux:button>
    @endcan
</div>
