<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

    public function with(): array
    {
        return [
            'filters' => request()->all()
        ];
    }
}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Reservation management') }}</flux:heading>
        <flux:text class="mb-6">{{ __('Manage and review reservations across sport fields.') }}</flux:text>
    </x-slot:sidebar>

    <x-slot:content>
        <div class="box-padding pt-2">
            <x-card>
                <livewire:components.table.reservation-table :filter="$filters"/>
            </x-card>
        </div>
    </x-slot:content>
</div>
