<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\SettingService;

new
#[Layout('components.layouts.sidebar')]
class extends Component {

    public function with(): array
    {
        return [
            'emailVerificationEnabled' => app(SettingService::class)->get('email_verification_enabled', true)
        ];
    }
}
 ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('User management') }}</flux:heading>

        <div class="flex flex-col gap-4">
            <x-universal.accordion>
                <x-universal.accordion.item :title="__('Filters')" open>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
                        <livewire:components.filters.text-filter
                            target="update-filter-user-table"
                            filter-key="name"
                            :label="__('Name')"
                            :placeholder="__('Search by name')"
                        />

                        <livewire:components.filters.text-filter
                            target="update-filter-user-table"
                            filter-key="email"
                            :label="__('Email')"
                            :placeholder="__('Search by email')"
                        />

                        <livewire:components.filters.text-filter
                            target="update-filter-user-table"
                            filter-key="phone"
                            :label="__('Phone number')"
                            :placeholder="__('Search by phone number')"
                        />

                        <livewire:components.filters.date-range-filter
                            target="update-filter-user-table"
                            filter-key-from="created_at_from"
                            filter-key-to="created_at_to"
                            :label="__('Joined at')"
                        />

                        @if($emailVerificationEnabled)
                            <livewire:components.filters.select-filter
                                target="update-filter-user-table"
                                filter-key="verified"
                                :label="__('Verified')"
                                :options="[
                                    ['id' => 'yes', 'name' => __('Yes')],
                                    ['id' => 'no', 'name' => __('No')]
                                ]"
                            />
                        @endif

                        <div class="md:col-span-2 lg:col-span-1">
                            <livewire:components.filters.boolean-filter
                                target="update-filter-user-table"
                                filter-key="trashed"
                                :label="__('Show deactivated')"
                            />
                        </div>

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('user.manage')"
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
                <livewire:components.table.user-table
                    :useUrlParams="true"
                    :perPage="15"
                />
            </x-card>
        </div>
    </x-slot:content>
</div>
