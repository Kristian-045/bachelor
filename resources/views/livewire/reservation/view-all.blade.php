<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

}
 ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Reservation management') }}</flux:heading>

        <div class="space-y-4">
            <livewire:components.filters.date-filter
                target="update-filter-reservation-table"
                filter-key="date"
                :label="__('Date')"
            />

            <livewire:components.filters.sport-field-filter
                target="update-filter-reservation-table"
                filter-key="sport_fields"
                :label="__('Sport field')"
            />

            <x-mary-button
                :label="__('Clear filters')"
                class="btn-ghost w-full btn-sm"
                :link="route('reservation.view-all')"
                icon="o-x-mark"
            />
        </div>

    </x-slot:sidebar>

    <x-slot:content>
        <div class="box-padding pt-2">
            <x-card>
                <livewire:components.table.reservation-table
                    :useUrlParams="true"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
