<?php

use App\Models\Group;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new
#[Layout('components.layouts.sidebar')]
class extends Component {
    use Toast;

    public Group $group;
}; ?>

<div>
    <x-slot:sidebar>
        <h1 class="text-2xl first-letter:uppercase pb-4">{{__('Group')}}: {{$group->name}}</h1>
        <div class="gap-2 grid lg:grid-cols-1 md:grid-cols-2 items-end">
            <livewire:components.calendar.date-picker/>
            @can('create',  [\App\Models\Reservation::class, ['reserver_id' => $group->id, 'reserver_type' => Group::class]])
                <livewire:components.reservation.open-reservation-form-button/>
            @endcan
            <livewire:components.reservation-template.form-modal
                :reserver_id="$group->id"
                :reserver_type="\App\Models\Group::class"/>
            <livewire:components.reservation-template.manage-templates
                :filter="['filter'=>['reservers'=> [\App\Models\Group::class . ':' . $group->id]]]"/>
            @can('update', $group)
                <flux:button href="{{route('group.edit',$group)}}" wire:navigate>
                    {{__('Edit group')}}
                </flux:button>
            @endcan
            @can('delete', $group)
                <livewire:components.group.delete-group-btn :group="$group"/>
            @endcan
            <livewire:components.group.leave-group :group="$group"/>

            @can('manage_users',$group)
                <livewire:components.group.manage-users :group="$group"/>
            @endcan
            @can('manage_roles',$group)
                <livewire:components.group.manage-roles :group="$group"></livewire:components.group.manage-roles>
            @endcan
            <livewire:components.universal.contact-information :model="$group"/>
            <livewire:components.calendar.filter type="group"/>
        </div>
    </x-slot:sidebar>
    <x-slot:content>
        <div class="pt-2 md:px-5">
            <livewire:components.calendar.calendar
                :reservers="[['reserver_type'=>\App\Models\Group::class,'reserver_id'=>$group->id]]"
            />
        </div>
    </x-slot:content>
</div>
