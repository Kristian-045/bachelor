<?php

use App\Models\Group;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

}; ?>

<div>
    <x-slot:sidebar>
        <div class="flex items-center justify-between mb-4">
            <flux:heading size="xl">{{ __('Group management') }}</flux:heading>
            @can('create', Group::class)
                <flux:button icon="plus" variant="subtle" :href="route('group.create')" size="sm"/>
            @endcan
        </div>

        <div class="space-y-2">
            <livewire:components.filters.text-filter
                target="update-filter-group-table"
                filter-key="name"
                :label="__('Name')"
                :placeholder="__('Search by name')"
            />

            {{-- We can add visibility filter here if we create a select-filter component, 
                 or just stick to text and boolean for now like users/reservations --}}

            <livewire:components.filters.date-range-filter
                target="update-filter-group-table"
                filter-key-from="created_at_from"
                filter-key-to="created_at_to"
                :label="__('Created at')"
            />

            <livewire:components.filters.boolean-filter
                target="update-filter-group-table"
                filter-key="trashed"
                :label="__('Show deactivated')"
            />

            <x-mary-button
                :label="__('Clear filters')"
                class="btn-ghost w-full btn-sm"
                :link="route('group.manage')"
                icon="o-x-mark"
            />
        </div>
    </x-slot:sidebar>

    <x-slot:content>
        <div class="box-padding pt-2">
            <x-card>
                <livewire:components.table.group-table
                    :useUrlParams="true"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
