<?php

use App\Models\Group;
use App\Models\SportField;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new
#[Layout('components.layouts.sidebar')]
class extends Component {
    use Toast;

    public SportField $sport_field;

    public function mount(SportField $sport_field): void
    {
    }

    #[Computed]
    public function hasActions(): bool
    {
        return auth()->user()?->can('create', Reservation::class)
            || auth()->user()?->can('create', [ReservationTemplate::class, ['sport_field_id' => $this->sport_field->id]])
            || auth()->user()?->can('showManage', [ReservationTemplate::class, ['sport_field_id' => $this->sport_field->id]])
            || auth()->user()?->can('update', SportField::class)
            || auth()->user()?->can('delete', SportField::class);
    }

}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Sport field') }}: {{ $sport_field->name }}</flux:heading>

        <div class="gap-2 grid lg:grid-cols-1 md:grid-cols-2 items-end space-y-0">
            <livewire:components.calendar.date-picker/>

            <x-universal.accordion>
                @if($this->hasActions)
                    <x-universal.accordion.item :title="__('Actions')" open>
                        <div class="flex flex-col gap-y-2.5">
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
                    <div class="flex flex-col gap-y-2.5">
                        <livewire:components.filters.reserver-filter
                            target="update-calendar-filters"
                            filter-key="reservers"
                            :label="__('Reservers')"
                            :permissions="[]"
                            :show-public="true"
                        />

                        <x-mary-button
                            :label="__('Clear filters')"
                            class="btn-ghost w-full btn-sm"
                            :link="route('sport-field.view', $sport_field)"
                            icon="o-x-mark"
                        />
                    </div>
                </x-universal.accordion.item>

                <x-universal.accordion.item :title="__('Information')" open>
                    <livewire:components.sport-field.sport-field-information :sport-field="$sport_field"/>
                </x-universal.accordion.item>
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
