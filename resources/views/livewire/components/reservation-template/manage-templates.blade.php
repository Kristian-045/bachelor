<?php

use App\Models\ReservationTemplate;
use Livewire\Volt\Component;

new class extends Component {
    public array $filter = [];
    public array $reserver = [];
    public bool $modal = false;
    public bool $showReserver = true;

    public function mount(array $filter = []): void
    {
        $this->filter = $filter;
        $reservers = $this->filter['filter']['reservers'] ?? [];
        if (count($reservers) === 1) {
            $this->showReserver = false;
            $item = $reservers[0];
            if (is_string($item) && str_contains($item, ':')) {
                [$type, $id] = explode(':', $item);
                $this->reserver = [
                    'reserver_type' => str_contains($type, '\\') ? $type : "App\\Models\\$type",
                    'reserver_id' => $id
                ];
            }
        }
    }
}; ?>
<div class="w-full contents">
    @can('showManage',[ReservationTemplate::class, $reserver])
        <x-mary-modal wire:model="modal" without-trap-focus
                      box-class="md:w-[1000px] max-w-200!">
            <flux:heading class="pb-4" size="xl">{{__('Manage reservation templates')}}</flux:heading>
            <livewire:components.table.reservation-template-table :filter="$filter" :showReserver="$showReserver"/>
        </x-mary-modal>

        <flux:button data-test="open-manage-templates-modal-button" @click="$wire.modal = true" class="w-full">
            {{__('Manage reservation templates')}}
        </flux:button>
    @endcan
</div>
