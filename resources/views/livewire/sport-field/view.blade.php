<?php

use App\Models\Group;
use App\Models\SportField;
use Livewire\Attributes\Layout;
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

}; ?>

<div>
    <x-slot:sidebar>
        <h1 class="text-2xl first-letter:uppercase pb-4">{{__('Sport field')}}: {{$sport_field->name}}</h1>
        <div class="gap-2 grid lg:grid-cols-1 md:grid-cols-2 items-end">
            <livewire:components.calendar.date-picker/>
            <livewire:components.reservation.open-reservation-form-button/>
            <livewire:components.reservation-template.form-modal
                :sport_field_id="$sport_field->id"/>
            <livewire:components.reservation-template.manage-templates
                :filter="['filter'=>['sport_fields'=> [$sport_field->id]]]"/>

            @can('update', SportField::class)
                <flux:button href="{{route('sport-field.edit',$sport_field)}}">
                    {{__('Edit group information')}}
                </flux:button>
            @endcan
            @can('delete', SportField::class)
                <livewire:components.sport-field.delete-sport-field
                    :sportField="$sport_field"
                />
            @endcan
            <livewire:components.universal.contact-information :model="$sport_field"/>
            <livewire:components.calendar.filter type="sport-field"/>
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
