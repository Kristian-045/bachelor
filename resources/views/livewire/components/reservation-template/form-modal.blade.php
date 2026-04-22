<?php

use App\Models\ReservationTemplate;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component {
    public array $templates_filter = [];
    public array $reserver = [];
    public bool $modal = false;

    public function mount(array $filter = [], ?string $reserver_type = null, ?string $reserver_id = null, ?int $sport_field_id = null): void
    {
        $this->templates_filter = $filter;

        if ($reserver_type) {
            $this->templates_filter['reserver_type'] = $reserver_type;
        }
        if ($reserver_id) {
            $this->templates_filter['reserver_id'] = $reserver_id;
        }
        if ($sport_field_id) {
            $this->templates_filter['sport_field_id'] = $sport_field_id;
        }

        $reserver_type = $reserver_type ?? $this->templates_filter['filter']['reserver_type'] ?? null;
        $reserver_id = $reserver_id ?? $this->templates_filter['filter']['reserver_id'] ?? null;

        if ($reserver_type && $reserver_id) {
            $this->reserver = [
                'reserver_type' => $reserver_type,
                'reserver_id' => $reserver_id
            ];
        }
    }

    #[On('close-create-reservation-template')]
    public function close(): void
    {
        $this->modal = false;
    }
};
?>

<div class="contents">
    @can('create',[ReservationTemplate::class, $reserver])
        <x-mary-modal wire:model="modal" without-trap-focus
                      box-class="md:w-[1000px] max-w-200! max-h-[90vh]">
            <livewire:reservation-template.form :default_values="$templates_filter" :is_modal="true"/>
        </x-mary-modal>
        <flux:button data-test="open-create-template-modal-button" @click="$wire.modal=true">
            {{__('Create reservation template')}}
        </flux:button>
    @endcan
</div>
