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
            <x-mary-input
                wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Search ...') }}">
                <x-slot:append>
                    <x-mary-button
                        icon="o-magnifying-glass"
                        class="join-item"
                        spinner="search">
                    </x-mary-button>
                </x-slot:append>
            </x-mary-input>
            <flux:link href="{{route('group.view-all')}}">{{__('See all')}}</flux:link>
        </div>
        <div class="grid xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-5">
            @forelse($groups as $group)
                <livewire:components.group.group-card :group="$group" wire:key="group-card-{{$group->id}}"/>
            @empty
                <x-card>
                    <div class="bg-zinc-100  dark:bg-zinc-600 rounded-lg">
                        <flux:icon.photo
                            class="aspect-3/2 h-auto w-full stroke-[0.5px] text-zinc-500 dark:text-zinc-200"/>
                    </div>
                    <flux:heading class="text-[20px] text-center py-2">No data</flux:heading>
                </x-card>
            @endforelse
        </div>
    </div>
</div>
