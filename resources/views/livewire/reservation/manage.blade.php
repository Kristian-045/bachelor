<?php

use App\Models\Reservation;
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

        <div class="space-y-2.5">
            @can('create', Reservation::class)
                <flux:button href="{{ route('reservation.create') }}" class="w-full">
                    {{ __('Create reservation') }}
                </flux:button>
            @endcan

            <livewire:components.filters.date-range-filter
                target="update-filter-reservation-table"
                filter-key-from="date_from"
                filter-key-to="date_to"
                :label="__('Date')"
            />

            <livewire:components.filters.reserver-filter
                wire:key="filter-reservers"
                target="update-filter-reservation-table"
                filter-key="reservers"
                :label="__('Reservers')"
                :permissions="['manage_reservation_group']"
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
                :link="route('reservation.manage')"
                icon="o-x-mark"
            />
        </div>

    </x-slot:sidebar>

    <x-slot:content>
        <div class="box-padding pt-2">
            <x-card>
                <livewire:components.table.reservation-table
                    :useUrlParams="true"
                    :perPage="12"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
