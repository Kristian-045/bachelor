<?php

use App\Models\Group;
use App\Queries\GroupQuery;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new class extends Component {
    public string $query_class;
    public string $route;
    public string $title;
    public string $search = '';
    public int $item_count;
    public bool $pagination = false;

    public function mount(
        string $query_class,
        string $route,
        string $title,
        ?bool  $pagination = false,
        int    $item_count = 4)
    {
    }

    #[Computed]
    public function items(): LengthAwarePaginator
    {
        return (new $this->query_class)
            ->query([
                'filter' => [
                    'name' => $this->search
                ]
            ])
            ->paginate($this->item_count);
    }

}; ?>

<div>
    <div>
        <div class="pb-4 grid sm:flex flex-wrap items-center gap-3">
            <flux:heading size="xl">{{$title}}</flux:heading>
            <x-form.search-input wire:route.live.debounce.300ms="search"/>
            @if(!$pagination)
                <flux:link href="{{route($route.'.view-all')}}">{{__('See all')}}</flux:link>
            @endif
            @if($pagination && auth()->user()?->can('create_group_global'))
                <flux:button href="{{route('group.create')}}">
                    {{__('Create new '.$route)}}
                </flux:button>
            @endif
        </div>
        <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 gap-5">
            @forelse($this->items as $item)
                <livewire:components.universal.item-card
                    :item="$item"
                    :route="$route"
                    wire:key="{{$route}}-card-{{$item->id}}"/>

            @empty
                <livewire:empty-card/>
            @endforelse
        </div>
        @if($pagination)
            <div class="mt-6">
                {{ $this->items->links() }}
            </div>
        @endif
    </div>
</div>
