<?php

use App\Models\Group;
use App\Models\SportField;
use App\Models\User;
use App\Services\GroupService;
use App\Services\SportFieldService;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;

new class extends Component {
    public array $filter_groups = [];
    public ?bool $filter_my_reservations = false;
    public array $filter_sport_fields = [];

    public string $type;
    public bool $show_reserver_filter = true;
    public bool $show_sport_fields_filter = true;

    public ?User $user;
    public Collection $groups;
    public Collection $sport_fields;

    public function mount(string $type): void
    {
        $this->user = auth()->user();
        if ($type === 'my-reservations') {
            $this->groups = app(GroupService::class)->getGroupsForUser($this->user);
        } else if ($type === 'sport-field') {
            $this->groups = Group::whereHas('reservations')->get();
            $this->show_sport_fields_filter = false;
        } else if ($type === 'group') {
            $this->show_reserver_filter = false;
        }

        $this->sport_fields = app(SportFieldService::class)->getAll();
    }

    public function filter()
    {
        $reservers = [];
        if ($this->filter_my_reservations) {
            $reservers[] = ['reserver_id' => auth()->id(), 'reserver_type' => User::class];
        }
        foreach ($this->filter_groups as $group_id) {
            $reservers[] = ['reserver_id' => $group_id, 'reserver_type' => Group::class];
        }
        $this->dispatch('filter-updated',
            reservers: $reservers,
            sport_fields: $this->filter_sport_fields
        );
    }
}
?>

<div class="md:col-span-2 lg:col-span-1 pt-3 w-full gap-y-2 grid">
    <flux:heading class="text-[20px] ">{{__('Filters')}}</flux:heading>

    @if($show_reserver_filter)
        <div class="grid gap-y-2">
            <flux:heading size="lg">{{__('Reservers')}}</flux:heading>
            <flux:checkbox.group wire:model="filter_groups">
                <flux:checkbox.all :label="__('All reservers')"/>
                @auth
                    <flux:field variant="inline">
                        <flux:checkbox wire:model="filter_my_reservations"/>
                        <flux:label>{{__('My reservations')}}</flux:label>
                        <flux:error name="terms"/>
                    </flux:field>
                @endauth
                @foreach($groups as $group)
                    <flux:checkbox :value="$group->id" :label="$group->name"/>
                @endforeach
            </flux:checkbox.group>
        </div>
    @endif
    @if($show_sport_fields_filter)
        <div class="grid gap-y-2">
            <flux:heading size="lg">{{__('Sport field')}}</flux:heading>
            <flux:checkbox.group wire:model="filter_sport_fields">
                <flux:checkbox.all :label="__('All sport fields')"/>
                @foreach($sport_fields as $sport_field)
                    <flux:checkbox class="" :value="$sport_field->id" :label="$sport_field->name"/>
                @endforeach
            </flux:checkbox.group>
        </div>
    @endif
    <flux:button class="mt-2 max-w-[300px]" wire:click="filter()">{{__('Search')}}</flux:button>
</div>

