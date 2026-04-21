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

        <div class="flex flex-col gap-4">
            @can('create', ReservationTemplate::class)
                <flux:button href="{{ route('reservation-template.create') }}" class="w-full">
                    {{ __('Create reservation template') }}
                </flux:button>
            @endcan

            <x-universal.accordion>
                <x-universal.accordion.item :title="__('Filters')" open>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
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
                            global-action="reservation_template"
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

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('reservation-template.manage')"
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
                <livewire:components.table.reservation-template-table
                    :useUrlParams="true"
                    :perPage="12"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
