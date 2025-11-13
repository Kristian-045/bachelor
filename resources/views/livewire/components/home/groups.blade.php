<?php

use App\Models\Group;
use App\Queries\GroupQuery;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new class extends Component {

    public string $search = '';

    public function with(): array
    {
        return [
            'groups' => (new GroupQuery())
                ->query([
                    'filter' => [
                        'name' => $this->search
                    ]])
                ->take(4)
                ->get()
        ];
    }

}; ?>

<div>
    <div>
        <div class="pb-3 flex flex-wrap items-center gap-6">
            <flux:heading size="xl">{{__('Our groups')}}</flux:heading>
            <x-form.search-input wire:model.live.debounce.300ms="search"/>
            <flux:link href="{{route('group.view-all')}}">{{__('See all')}}</flux:link>
        </div>
        <div class="grid xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-5">
            @forelse($groups as $group)
                <livewire:components.group.group-card :group="$group" wire:key="group-card-{{$group->id}}"/>
            @empty
                <livewire:empty-card />
            @endforelse
        </div>
    </div>
</div>
