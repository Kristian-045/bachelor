<?php

use App\Services\ReserverSearchService;
use Livewire\Volt\Component;
use App\Models\User;
use App\Models\Group;
use App\Models\Guest;
use Illuminate\Support\Collection;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public string $globalAction = 'reservation';
    public array $permissions = [];
    public bool $showPublic = false;
    public Collection $options;
    public array $value = [];

    public function mount(string $filterKey, string $target = 'reservation-table', string $label = '', ?array $permissions = null, bool $showPublic = false, string $globalAction = 'reservation'): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter by reserver');
        $this->showPublic = $showPublic;
        $this->globalAction = $globalAction;
        
        if ($permissions !== null) {
            $this->permissions = $permissions;
        }

        $urlValue = request()->query($this->filterKey);
        if ($urlValue) {
            $this->value = is_array($urlValue) ? $urlValue : explode(',', $urlValue);
        }
        $this->search();
    }

    public function search(string $value = ''): void
    {
        $this->options = app(ReserverSearchService::class)->search(
            user: auth()->user(),
            value: $value,
            permissions: $this->permissions,
            globalAction: $this->globalAction,
            showPublic: $this->showPublic,
            selectedIds: $this->value
        );
    }
}; ?>

<div x-data="{
    update(name, value) {
        value = (value ?? []).filter(v => v !== '__rm__');

        const url = new URL(window.location.href);
        if (value.length > 0) {
            url.searchParams.set(name, value.join(','));
        } else {
            url.searchParams.delete(name);
        }
        window.history.pushState({}, '', url);

        $wire.dispatch('{{ $target }}', { name: '{{ $filterKey }}', value: value });
    }
}" data-test="reserver-filter">
    <x-mary-choices
        :label="$label"
        wire:model.live="value"
        :options="$options"
        placeholder="{{ __('Search') }} ..."
        :no-result-text="__('No results found.')"
        debounce="300ms"
        searchable
        clearable
        @change-selection="update('{{ $filterKey }}', $event.detail.value)"
    >
        @scope('item', $item)
        <x-mary-list-item :item="$item" sub-value="type">
            <x-slot:avatar>
                <x-mary-icon :name="$item['icon']" class="bg-base-200 p-2 w-9 h-9 rounded-full"/>
            </x-slot:avatar>
            <x-slot:sub-value>
                <div class="flex flex-col">
                    @if($item['email'])
                        <span class="text-xs text-zinc-400">{{ $item['email'] }}</span>
                    @endif
                    <span class="text-xs text-zinc-500">{{ $item['type'] }}</span>
                </div>
            </x-slot:sub-value>
        </x-mary-list-item>
        @endscope
        @scope('selection', $item)
        <span>
                <x-mary-icon :name="$item['icon']" class="w-4 h-4"/>
                {{ $item['name'] }}
            </span>
        @endscope
    </x-mary-choices>
</div>

