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
    public string $model;

    public function mount(
        string  $model,
        string  $title,
        ?string $query_class = null,
        ?bool   $pagination = false,
        int     $item_count = 4)
    {
        $modelBase = class_basename($model);
        $this->route = Str::kebab($modelBase);
        if ($query_class === null) {
            $this->query_class = 'App\\Queries\\'. $modelBase. 'Query';
        }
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
            @if($pagination)
                @can('create',$model)
                    <flux:button href="{{route($route.'.create')}}">
                        {{__('Create new '.$route)}}
                    </flux:button>
                @endcan
            @else
                <flux:link href="{{route($route.'.view-all')}}">{{__('See all')}}</flux:link>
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
