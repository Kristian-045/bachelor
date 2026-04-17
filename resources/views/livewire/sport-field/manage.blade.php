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

        <div class="space-y-2.5">
            @can('store', SportField::class)
                <flux:button href="{{route('sport-field.create')}}"
                             class="w-full">
                    {{__('Create sport field')}}
                </flux:button>
            @endcan

            <livewire:components.filters.text-filter
                target="update-filter-sport-field-table"
                filter-key="name"
                :label="__('Name')"
                :placeholder="__('Search by name')"
            />

            <x-mary-button
                :label="__('Clear filters')"
                class="btn-ghost w-full btn-sm"
                :link="route('sport-field.manage')"
                icon="o-x-mark"
            />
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
