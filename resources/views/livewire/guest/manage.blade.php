<?php

use App\Models\Guest;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Guest management') }}</flux:heading>

        <div class="space-y-2.5">
            <livewire:components.filters.text-filter
                target="update-filter-guest-table"
                filter-key="name"
                :label="__('Name')"
                :placeholder="__('Search by name')"
            />

            <livewire:components.filters.text-filter
                target="update-filter-guest-table"
                filter-key="email"
                :label="__('Email')"
                :placeholder="__('Search by email')"
            />

            <livewire:components.filters.text-filter
                target="update-filter-guest-table"
                filter-key="phone"
                :label="__('Phone number')"
                :placeholder="__('Search by phone number')"
            />

            <livewire:components.filters.date-range-filter
                target="update-filter-guest-table"
                filter-key-from="created_at_from"
                filter-key-to="created_at_to"
                :label="__('Created at')"
            />

            <livewire:components.filters.boolean-filter
                target="update-filter-guest-table"
                filter-key="trashed"
                :label="__('Show deactivated')"
            />

            <x-mary-button
                :label="__('Clear filters')"
                class="btn-ghost w-full btn-sm"
                :link="route('guest.manage')"
                icon="o-x-mark"
            />
        </div>
    </x-slot:sidebar>

    <x-slot:content>
        <div class="box-padding pt-2">
            <x-card>
                <livewire:components.table.guest-table
                    :useUrlParams="true"
                    :perPage="15"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
