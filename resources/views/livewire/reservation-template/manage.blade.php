<?php

use App\Models\ReservationTemplate;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

}
?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Manage reservation templates') }}</flux:heading>

        <div class="space-y-2.5">
            @can('create', ReservationTemplate::class)
                <flux:button href="{{ route('reservation-template.create') }}" class="w-full">
                    {{ __('Create reservation template') }}
                </flux:button>
            @endcan

            <livewire:components.filters.date-range-filter
                target="update-filter-reservation-table"
                filter-key-from="from_date"
                filter-key-to="until_date"
                :label="__('Date')"
            />

            <livewire:components.filters.reserver-filter
                wire:key="filter-reservers"
                target="update-filter-reservation-table"
                filter-key="reservers"
                :label="__('Reservers')"
                :permissions="['manage_reservation_template_group']"
            />

            <livewire:components.filters.sport-field-filter
                wire:key="filter-sport-fields"
                target="update-filter-reservation-table"
                filter-key="sport_fields"
                :label="__('Sport field')"
            />

            <livewire:components.filters.type-filter
                wire:key="filter-type"
                target="update-filter-reservation-table"
                filter-key="type"
                :label="__('Reservation type')"
            />

            <x-mary-button
                :label="__('Clear filters')"
                class="btn-ghost w-full btn-sm"
                :link="route('reservation-template.manage')"
                icon="o-x-mark"
            />
        </div>

    </x-slot:sidebar>

    <x-slot:content>
        <div class="box-padding pt-2">
            <x-card>
                <livewire:components.table.reservation-template-table
                    :useUrlParams="true"
                    :perPage="12"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
