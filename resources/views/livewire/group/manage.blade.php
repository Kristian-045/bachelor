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

        <div class="flex flex-col gap-4">
            @can('create', Group::class)
                <flux:button href="{{route('group.create')}}"
                             class="w-full">
                    {{__('Create group')}}
                </flux:button>
            @endcan

            <x-universal.accordion>
                <x-universal.accordion.item :title="__('Filters')" open>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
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
                            <div class="md:col-span-2 lg:col-span-1">
                                <livewire:components.filters.boolean-filter
                                    target="update-filter-group-table"
                                    filter-key="trashed"
                                    :label="__('Show deactivated')"
                                />
                            </div>
                        @endcan

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('group.manage')"
                            icon="x-mark"
                            wire:navigate
                            data-test="clear-filters-button"
                        >
                            {{ __('Clear filters') }}
                        </flux:button>
                    </div>
                </x-universal.accordion.item>
            </x-universal.accordion>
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
