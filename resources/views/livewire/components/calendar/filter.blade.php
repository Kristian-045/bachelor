<?php

use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;

new class extends Component {
    public array $filter_groups = [];
    public ?bool $filter_my_reservations = false;
    public string $type;
    public User $user;
    public Collection $groups;


    public function mount(string $type): void
    {
        $this->user = auth()->user();
        if ($type = 'my-reservations') {
            $this->groups = $this->user->groups()->whereHas('reservations')->get();
            $this->filter_my_reservations = true;
        }

        $this->filter_groups = $this->groups->pluck('id')->toArray();
    }

    public function filter()
    {
        $reservers = [];
        if ($this->filter_my_reservations){
            $reservers[]=['reserver_id'=>auth()->id(), 'reserver_type'=>User::class];
        }
        foreach ($this->filter_groups as $group_id) {
            $reservers[]=['reserver_id'=>$group_id, 'reserver_type'=>Group::class];
        }
        $this->dispatch('filter-updated',
            reservers:$reservers,
            sport_fields:null
        );
    }
}
?>

<div class="pt-4 w-full gap-y-2 grid">
    <flux:heading class="text-[20px] ">{{__('Filters')}}:</flux:heading>


    <flux:field variant="inline">
        <flux:checkbox wire:model="filter_my_reservations"/>
        <flux:label>{{__('My reservations')}}</flux:label>
        <flux:error name="terms"/>
    </flux:field>


    <div class="grid gap-y-2">
        <flux:heading size="lg">{{__('Groups')}}:</flux:heading>
        <flux:checkbox.group wire:model="filter_groups">
            <flux:checkbox.all :label="__('All groups')"/>
            @foreach($groups as $group)
                <flux:checkbox :value="$group->id" :label="$group->name"/>
            @endforeach
        </flux:checkbox.group>
    </div>
    <flux:button class="mt-2" wire:click="filter()">{{__('Search')}}</flux:button>
</div>

