<?php

use App\Models\Reservation;
use App\Services\SettingService;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

    public function with(): array
    {
        return [
            'guestVerificationEnabled' => app(SettingService::class)->get('guest_email_verification_enabled', true)
        ];
    }
}
?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Reservation management') }}</flux:heading>

        <div class="flex flex-col gap-4">
            @can('create', Reservation::class)
                <flux:button href="{{ route('reservation.create') }}" class="w-full">
                    {{ __('Create reservation') }}
                </flux:button>
            @endcan

            <x-universal.accordion>
                <x-universal.accordion.item :title="__('Filters')" open>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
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
                            data-test="reserver-filter"
                        />

                        <livewire:components.filters.sport-field-filter
                            wire:key="filter-sport-fields"
                            target="update-filter-reservation-table"
                            filter-key="sport_fields"
                            :label="__('Sport field')"
                            data-test="sport-field-filter"
                        />

                        <livewire:components.filters.template-filter
                            wire:key="filter-templates"
                            target="update-filter-reservation-table"
                            filter-key="template_id"
                            :label="__('Reservation templates')"
                            data-test="template-filter"
                        />

                        <livewire:components.filters.type-filter
                            wire:key="filter-type"
                            target="update-filter-reservation-table"
                            filter-key="type"
                            :label="__('Reservation type')"
                        />

                        @if($guestVerificationEnabled)
                            <livewire:components.filters.select-filter
                                target="update-filter-reservation-table"
                                filter-key="verified"
                                :label="__('Verified')"
                                :options="[
                                    ['id' => 'yes', 'name' => __('Yes')],
                                    ['id' => 'no', 'name' => __('No')]
                                ]"
                            />
                        @endif

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('reservation.manage')"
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
                <livewire:components.table.reservation-table
                    :useUrlParams="true"
                    :perPage="12"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
