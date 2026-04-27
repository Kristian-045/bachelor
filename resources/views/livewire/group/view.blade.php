<?php

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Volt\Component;

new
#[Layout('components.layouts.sidebar')]
class extends Component {


    public Group $group;

    #[Computed]
    public function hasActions(): bool
    {
        $reserver = ['reserver_id' => $this->group->id, 'reserver_type' => Group::class];

        return Gate::allows('create', [Reservation::class, $reserver])
            || Gate::allows('create', [ReservationTemplate::class, $reserver])
            || Gate::allows('showManage', [ReservationTemplate::class, $reserver])
            || Gate::allows('update', $this->group)
            || Gate::allows('delete', $this->group)
            || Gate::allows('manage_users', $this->group)
            || Gate::allows('manage_roles', $this->group)
            || GroupUser::whereGroupId($this->group->id)->whereUserId(auth()->id())->exists();
    }
}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Group') }}: {{ $group->name }}</flux:heading>

        <div class="flex flex-col gap-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1">
                <livewire:components.calendar.date-picker/>
            </div>

            <x-universal.accordion>
                @if($this->hasActions)
                    <x-universal.accordion.item :title="__('Actions')" open>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
                            @can('create',  [Reservation::class, ['reserver_id' => $group->id, 'reserver_type' => Group::class]])
                                <livewire:components.reservation.open-reservation-form-button/>
                            @endcan
                            <livewire:components.reservation-template.form-modal
                                :reserver_id="$group->id"
                                :reserver_type="\App\Models\Group::class"/>
                            <livewire:components.reservation-template.manage-templates
                                :filter="['filter'=>['reservers'=> [\App\Models\Group::class . ':' . $group->id]]]"/>

                            @can('update', $group)
                                <flux:button href="{{route('group.edit',$group)}}" wire:navigate class="w-full">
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
                                <livewire:components.group.manage-roles
                                    :group="$group"></livewire:components.group.manage-roles>
                            @endcan
                        </div>
                    </x-universal.accordion.item>
                @endif

                <x-universal.accordion.item :title="__('Filters')">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-2.5">
                        <livewire:components.filters.sport-field-filter
                            target="update-calendar-filters"
                            filter-key="sport_fields"
                            :label="__('Sport fields')"
                        />

                        <flux:button
                            variant="ghost"
                            class="border border-zinc-200 dark:border-zinc-700 w-full md:col-span-2 lg:col-span-1 mt-2"
                            :href="route('group.view', $group)"
                            icon="x-mark"
                            wire:navigate
                        >
                            {{ __('Clear filters') }}
                        </flux:button>
                    </div>
                </x-universal.accordion.item>

                <x-universal.accordion.item :title="__('Information')" open>
                    <livewire:components.universal.contact-information :model="$group"/>
                </x-universal.accordion.item>

                @if($group->description)
                    <x-universal.accordion.item :title="__('Additional information')">
                        <flux:text class="whitespace-pre-line">{{ $group->description }}</flux:text>
                    </x-universal.accordion.item>
                @endif
            </x-universal.accordion>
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
