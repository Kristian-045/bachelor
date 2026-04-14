<?php

use Livewire\Volt\Component;
use App\Models\User;
use App\Models\Group;
use App\Models\Guest;
use Illuminate\Support\Collection;

new class extends Component {
    public string $filterKey;
    public string $target;
    public string $label;
    public Collection $options;
    public array $value = [];

    public function mount(string $filterKey, string $target = 'reservation-table', string $label = ''): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter by reserver');

        $urlValue = request()->query($this->filterKey);
        if ($urlValue) {
            $this->value = is_array($urlValue) ? $urlValue : explode(',', $urlValue);
        }

        $this->search();
    }

    public function search(string $value = '')
    {
        $selectedIds = collect($this->value);

        $types = [
            'User' => User::class,
            'Group' => Group::class,
            'Guest' => Guest::class
        ];

        $results = collect();

        foreach ($types as $short => $class) {
            $typeSelectedIds = $selectedIds
                ->filter(fn($id) => is_string($id) && str_starts_with($id, "$short:"))
                ->map(fn($id) => explode(':', $id)[1])
                ->toArray();

            $query = $class::query()->where('name', 'like', "%$value%")->take(5);

            if (!empty($typeSelectedIds)) {
                 $selectedItems = $class::whereIn('id', $typeSelectedIds)->get();
                 $results = $results->merge($selectedItems->map(fn($i) => [
                     'id' => "$short:{$i->id}",
                     'name' => $i->name,
                     'type' => __($short),
                     'icon' => $this->getIcon($short)
                 ]));
            }

            $results = $results->merge($query->get()->map(fn($i) => [
                'id' => "$short:{$i->id}",
                'name' => $i->name,
                'type' => __($short),
                'icon' => $this->getIcon($short)
            ]));
        }

        $this->options = $results->unique('id')->values();
    }

    private function getIcon(string $type): string
    {
        return match($type) {
            'User' => 'o-user',
            'Group' => 'o-user-group',
            'Guest' => 'o-user-plus',
            default => 'o-user'
        };
    }

    public function updatedValue($value): void
    {
        if ($value === '__rm__') {
            return;
        }

        $this->dispatch($this->target, name: $this->filterKey, value: $this->value);

        // Update URL
        $jsonValue = json_encode($this->value);
        $this->js("
            const url = new URL(window.location.href);
            let value = {$jsonValue};
            if (!Array.isArray(value)) {
                value = (value === null || value === undefined || value === '__rm__') ? [] : [value];
            }
            value = value.filter(v => v !== '__rm__');
            if (value.length > 0) {
                url.searchParams.set('{$this->filterKey}', value.join(','));
            } else {
                url.searchParams.delete('{$this->filterKey}');
            }
            window.history.pushState({}, '', url);
        ");
    }
}; ?>

<div>
    <x-mary-choices
        :label="$label"
        wire:model.live="value"
        :options="$options"
        placeholder="{{ __('Search') }} ..."
        debounce="300ms"
        searchable
        clearable
    >
        @scope('item', $item)
            <x-mary-list-item :item="$item" sub-value="type">
                <x-slot:avatar>
                    <x-mary-icon :name="$item['icon']" class="bg-base-200 p-2 w-9 h-9 rounded-full" />
                </x-slot:avatar>
            </x-mary-list-item>
        @endscope

        @scope('selection', $item)
            <span>
                <x-mary-icon :name="$item['icon']" class="w-4 h-4" />
                {{ $item['name'] }}
            </span>
        @endscope
    </x-mary-choices>
</div>
