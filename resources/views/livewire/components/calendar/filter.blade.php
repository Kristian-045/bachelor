<?php

use App\Models\Group;
use App\Models\User;
use Livewire\Volt\Component;

new class extends Component {
    public array $filter_group = [];
    public string $type;
    public User $user;
    public \Illuminate\Support\Collection $groups;

    public function mount(string $type): void
    {
        $this->user = auth()->user();
        if ($type='my-reservations'){
            $this->groups = $this->user->groups()->whereHas('reservations')->get();
        }

        $this->filter_group=$this->groups->pluck('id')->toArray();
    }

    public function test(){
        dd($this->filter_group);
    }
}
?>

<div class="pt-4 w-full gap-y-2 grid">
    <flux:heading class="text-[20px] ">{{__('Filters')}}:</flux:heading>
    <div class="grid gap-y-2">
        <flux:heading>{{__('Groups')}}:</flux:heading>
        <flux:checkbox.group wire:model="filter_group">
            <flux:checkbox.all :label="__('All groups')"/>
            @foreach($groups as $group)
                <flux:checkbox :value="$group->id" :label="$group->name"/>
            @endforeach
        </flux:checkbox.group>
    </div>
    <flux:button wire:click="test">{{__('Search')}}</flux:button>
</div>

