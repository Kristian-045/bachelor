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

    public function mount(Group $group): void
    {
    }

}; ?>

<div>
    <x-slot:sidebar>
        <h1 class="text-2xl first-letter:uppercase pb-4">{{__('Group')}}: {{$group->name}}</h1>
        <div class="gap-2 grid lg:grid-cols-1 md:grid-cols-2 items-end">
            <livewire:components.calendar.date-picker/>
            @can('showCreate',  [\App\Models\Reservation::class, ['reserver_id' => $group->id, 'reserver_type' => Group::class]])
                <livewire:components.reservation.open-reservation-form-button/>
            @endcan
            @can('update', $group)
                <flux:button href="{{route('group.edit',$group)}}" wire:navigate>
                    {{__('Edit group information')}}
                </flux:button>
            @endcan
            @can('manage_users',$group)
                <livewire:group.manage-users :group="$group"/>
            @endcan
            @can('manage_roles',$group)
                <livewire:group.manage-roles :group="$group"></livewire:group.manage-roles>
            @endcan
        </div>
    </x-slot:sidebar>
    <x-slot:content>
        <div class="pt-2 md:px-5">
            <livewire:components.calendar.calendar
                :reserver_type="\App\Models\Group::class"
                :reserver_id="$group->id"
                :reservers="[['reserver_type'=>\App\Models\Group::class,'reserver_id'=>$group->id]]"
            />
        </div>
    </x-slot:content>
</div>
