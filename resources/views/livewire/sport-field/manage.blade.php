<?php

use App\Models\SportField;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Sport field management') }}</flux:heading>

        <div class="flex flex-col gap-4">
            @can('store', SportField::class)
                <flux:button href="{{route('sport-field.create')}}"
                             class="w-full">
                    {{__('Create sport field')}}
                </flux:button>
            @endcan

            <x-universal.accordion>
                <x-universal.accordion.item :title="__('Filters')" open>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
                        <livewire:components.filters.text-filter
                            target="update-filter-sport-field-table"
                            filter-key="name"
                            :label="__('Name')"
                            :placeholder="__('Search by name')"
                        />

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('sport-field.manage')"
                            icon="x-mark"
                            wire:navigate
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
                <livewire:components.table.sport-field-table
                    :useUrlParams="true"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
