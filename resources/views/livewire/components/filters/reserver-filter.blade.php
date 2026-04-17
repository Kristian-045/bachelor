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
    public array $permissions = ['manage_reservation_group', 'manage_reservation_template_group'];
    public Collection $options;
    public array $value = [];

    public function mount(string $filterKey, string $target = 'reservation-table', string $label = '', ?array $permissions = null): void
    {
        $this->filterKey = $filterKey;
        $this->target = $target;
        $this->label = $label ?: __('Filter by reserver');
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
        $user = auth()->user();
        if (!$user) {
            $this->options = collect();
            return;
        }

        $canManageGlobal = $user->canPerform('manage', 'reservation');
        $selectedIds = collect($this->value);

        if ($canManageGlobal) {
            $types = [
                'User' => User::class,
                'Group' => Group::class,
                'Guest' => Guest::class
            ];
        } else {
            $types = [
                'User' => User::class,
                'Group' => Group::class
            ];
        }

        $results = collect();
        foreach ($types as $short => $class) {
            $typeSelectedIds = $selectedIds
                ->filter(fn($id) => is_string($id) && str_starts_with($id, "$short:"))
                ->map(fn($id) => explode(':', $id)[1])
                ->toArray();

            $query = $class::query()->where(function ($q) use ($value, $short) {
                $q->where('name', 'like', "%$value%");
                if ($short === 'User' || $short === 'Guest') {
                    $q->orWhere('email', 'like', "%$value%");
                }
            });

            if ($short === 'User' && !$canManageGlobal) {
                $query->where('users.id', $user->id);
            }

            if ($short === 'Group' && !$canManageGlobal) {
                $query->whereHas('roles', function ($q) use ($user) {
                    $q->whereHas('users', fn($uq) => $uq->where('users.id', $user->id));
                    
                    if (!empty($this->permissions)) {
                        $q->whereHas('permissions', fn($pq) => $pq->whereIn('code', $this->permissions));
                    }
                });
            }

            $query->take(5);

            if (!empty($typeSelectedIds)) {
                $selectedItemsQuery = $class::withTrashed()->whereIn('id', $typeSelectedIds);
                
                if ($short === 'User' && !$canManageGlobal) {
                    $selectedItemsQuery->where('users.id', $user->id);
                }

                if ($short === 'Group' && !$canManageGlobal) {
                    $selectedItemsQuery->whereHas('roles', function ($q) use ($user) {
                        $q->whereHas('users', fn($uq) => $uq->where('users.id', $user->id));
                        
                        if (!empty($this->permissions)) {
                            $q->whereHas('permissions', fn($pq) => $pq->whereIn('code', $this->permissions));
                        }
                    });
                }
                
                $results = $results->merge($selectedItemsQuery->get()->map(fn($i) => [
                    'id' => "$short:{$i->id}",
                    'name' => $i->name,
                    'email' => $short !== 'Group' ? $i->email : null,
                    'type' => __($short),
                    'icon' => $this->getIcon($short)
                ]));
            }

            $results = $results->merge($query->get()->map(fn($i) => [
                'id' => "$short:{$i->id}",
                'name' => $i->name,
                'email' => $short !== 'Group' ? $i->email : null,
                'type' => __($short),
                'icon' => $this->getIcon($short)
            ]));
        }

        $this->options = $results->unique('id')->values();
    }

    private function getIcon(string $type): string
    {
        return match ($type) {
            'User' => 'o-user',
            'Group' => 'o-user-group',
            'Guest' => 'o-user-plus',
            default => 'o-user'
        };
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
}">
    <x-mary-choices
        :label="$label"
        wire:model.live="value"
        :options="$options"
        placeholder="{{ __('Search') }} ..."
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

