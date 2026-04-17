<?php

use App\Models\Group;
use App\Models\GroupUser;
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

    public Group $group;

    #[Computed]
    public function hasActions(): bool
    {
        $reserver = ['reserver_id' => $this->group->id, 'reserver_type' => Group::class];

        return auth()->user()?->can('create', [Reservation::class, $reserver])
            || auth()->user()?->can('create', [ReservationTemplate::class, $reserver])
            || auth()->user()?->can('showManage', [ReservationTemplate::class, $reserver])
            || auth()->user()?->can('update', $this->group)
            || auth()->user()?->can('delete', $this->group)
            || auth()->user()?->can('manage_users', $this->group)
            || auth()->user()?->can('manage_roles', $this->group)
            || GroupUser::whereGroupId($this->group->id)->whereUserId(auth()->id())->exists();
    }
}; ?>

<div>
    <x-slot:sidebar>
        <flux:heading size="xl" class="mb-4">{{ __('Group') }}: {{ $group->name }}</flux:heading>

        <div class="gap-2 grid lg:grid-cols-1 md:grid-cols-2 items-end space-y-0">
            <livewire:components.calendar.date-picker/>

            <x-universal.accordion>
                @if($this->hasActions)
                    <x-universal.accordion.item :title="__('Actions')" open>
                        <div class="flex flex-col gap-y-2.5">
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
                    <div class="flex flex-col gap-y-2.5">
                        <livewire:components.filters.sport-field-filter
                            target="update-calendar-filters"
                            filter-key="sport_fields"
                            :label="__('Sport fields')"
                        />

                        <x-mary-button
                            :label="__('Clear filters')"
                            class="btn-ghost w-full btn-sm"
                            :link="route('group.view', $group)"
                            icon="o-x-mark"
                        />
                    </div>
                </x-universal.accordion.item>

                <x-universal.accordion.item :title="__('Information')" open>
                    <livewire:components.universal.contact-information :model="$group"/>
                </x-universal.accordion.item>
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
