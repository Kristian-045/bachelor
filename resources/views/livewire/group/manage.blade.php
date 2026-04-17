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
        <flux:heading size="xl" class="mb-4">{{ __('Group management') }}</flux:heading>

        <div class="space-y-2.5">
            @can('create', Group::class)
                <flux:button href="{{route('group.create')}}"
                             class="w-full">
                    {{__('Create group')}}
                </flux:button>
            @endcan

            <livewire:components.filters.text-filter
                target="update-filter-group-table"
                filter-key="name"
                :label="__('Name')"
                :placeholder="__('Search by name')"
            />


            <livewire:components.filters.date-range-filter
                target="update-filter-group-table"
                filter-key-from="created_at_from"
                filter-key-to="created_at_to"
                :label="__('Created at')"
            />

            @can('view_hidden_group_global')
                <livewire:components.filters.boolean-filter
                    target="update-filter-group-table"
                    filter-key="trashed"
                    :label="__('Show deactivated')"
                />
            @endcan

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
                    :perPage="12"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
