<?php

use App\Models\Group;
use App\Models\SportField;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;

new
#[Layout('components.layouts.sidebar')]
class extends Component {


    public SportField $sport_field;

    public function mount(SportField $sport_field): void
    {
    }

    #[Computed]
    public function hasActions(): bool
    {
        return Gate::allows('create', Reservation::class)
            || Gate::allows('create', [ReservationTemplate::class, ['sport_field_id' => $this->sport_field->id]])
            || Gate::allows('showManage', [ReservationTemplate::class, ['sport_field_id' => $this->sport_field->id]])
            || Gate::allows('update', $this->sport_field)
            || Gate::allows('delete', $this->sport_field);
    }

}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Sport field') }}: {{ $sport_field->name }}</flux:heading>

        <div class="flex flex-col gap-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1">
                <livewire:components.calendar.date-picker/>
            </div>

            <x-universal.accordion>
                @if($this->hasActions)
                    <x-universal.accordion.item :title="__('Actions')" open>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
                            <livewire:components.reservation.open-reservation-form-button/>
                            <livewire:components.reservation-template.form-modal
                                :sport_field_id="$sport_field->id"/>
                            <livewire:components.reservation-template.manage-templates
                                :filter="['filter'=>['sport_fields'=> [$sport_field->id]]]"/>

                            @can('update', SportField::class)
                                <flux:button href="{{route('sport-field.edit',$sport_field)}}" class="w-full">
                                    {{__('Edit group information')}}
                                </flux:button>
                            @endcan
                            @can('delete', SportField::class)
                                <livewire:components.sport-field.delete-sport-field
                                    :sportField="$sport_field"
                                />
                            @endcan
                        </div>
                    </x-universal.accordion.item>
                @endif

                <x-universal.accordion.item :title="__('Filters')">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
                        <livewire:components.filters.reserver-filter
                            target="update-calendar-filters"
                            filter-key="reservers"
                            :label="__('Reservers')"
                            :permissions="[]"
                            :show-public="true"
                        />

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('sport-field.view', $sport_field)"
                            icon="x-mark"
                            wire:navigate
                        >
                            {{ __('Clear filters') }}
                        </flux:button>
                    </div>
                </x-universal.accordion.item>

                <x-universal.accordion.item :title="__('Information')" open>
                    <livewire:components.sport-field.sport-field-information :sport-field="$sport_field"/>
                </x-universal.accordion.item>

                @if($sport_field->description)
                    <x-universal.accordion.item :title="__('Additional information')">
                        <flux:text class="whitespace-pre-line">{{ $sport_field->description }}</flux:text>
                    </x-universal.accordion.item>
                @endif
            </x-universal.accordion>
        </div>

    </x-slot:sidebar>
    <x-slot:content>
        <div class="pt-2 md:px-5">
            <livewire:components.calendar.calendar
                :sport_fields="[$sport_field->id]"
            />
        </div>
    </x-slot:content>
</div>
