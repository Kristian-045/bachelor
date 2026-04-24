<?php

use App\Models\Guest;
use App\Queries\GuestQuery;
use App\Services\GuestService;
use App\Livewire\Traits\HasBulkActions;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new class extends Component {
    use WithPagination, HasBulkActions;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'name', 'direction' => 'asc'];
    public bool $useUrlParams = false;
    public int $perPage = 7;

    public function mount(array $filter = [], bool $useUrlParams = false, int $perPage = 7): void
    {
        $this->filter = $filter;
        $this->useUrlParams = $useUrlParams;
        $this->perPage = $perPage;

        if ($this->useUrlParams) {
            $this->filter['filter'] = request()->query();
        }

        $this->updateHeaders();
    }

    public function updateHeaders(): void
    {
        $this->headers = [
            ['key' => 'id', 'label' => '#', 'hidden' => true],
            ['key' => 'name', 'label' => __('Name')],
            ['key' => 'email', 'label' => __('Email')],
            ['key' => 'phone', 'label' => __('Phone number'), 'sortable' => false],
            [
                'key' => 'status',
                'label' => __('Status'),
                'sortable' => false,
                'hidden' => data_get($this->filter, 'filter.trashed') !== 'with'
            ],
            ['key' => 'created_at', 'label' => __('Created at')],
        ];
    }

    public function with(): array
    {
        return [
            'guests' => (new GuestQuery())
                ->query($this->getQueryParams())
                ->paginate(
                    perPage: $this->perPage,
                    pageName: 'guest-page'
                )
        ];
    }

    #[On('confirm-delete-guest')]
    public function delete(Guest $guest): void
    {
        $service = app(GuestService::class);
        $result = $service->destroy($guest);
        $result->dispatch();
    }

    public function restore(int $id): void
    {
        $guest = Guest::withTrashed()->findOrFail($id);
        $service = app(GuestService::class);
        $result = $service->restore($guest);
        $result->dispatch();
    }

    protected function bulkActionService(): object
    {
        return app(GuestService::class);
    }

    protected function bulkActionModel(): string
    {
        return Guest::class;
    }

    #[On('update-filter-guest-table')]
    public function updateFilter(string $name, mixed $value): void
    {
        $this->filter['filter'][$name] = $value;
        if (blank($value)) {
            unset($this->filter['filter'][$name]);
        }
        $this->updateHeaders();
        $this->resetPage('guest-page');
    }

    #[On('bulk-restore-guests')]
    public function handleBulkRestore(): void
    {
        $this->bulkRestore();
    }

    #[On('bulk-delete-guests')]
    public function handleBulkDelete(): void
    {
        $this->bulkDelete();
    }

    public function clearSelection(): void
    {
        $this->selected = [];
    }
}; ?>

<div>
    <x-table.bulk-actions
        wire:model="selected"
        event="bulk-delete-guests"
        restore-event="bulk-restore-guests"
        :label="__('Selected guests')"
        :confirm-title="__('Deactivate guests')"
        :confirm-text="__('Are you sure you want to deactivate selected guests?')"
        :restore-title="__('Restore guests')"
        :restore-text="__('Are you sure you want to restore selected guests?')"
        :button-label="__('Deactivate')"
        button-icon="o-x-mark"
    />

    <div class="relative">
        <div wire:loading
             class="absolute inset-0 bg-white/50 dark:bg-base-100/50 z-10 backdrop-blur-sm flex items-center justify-center rounded-lg"></div>

        <x-mary-table
            wire:key="guest-table-{{ md5(serialize($this->filter)) }}"
            :headers="$headers"
            :sort-by="$sortBy"
            :rows="$guests"
            :link="route('guest.view', ['guest' => '[id]'])"
            selectable
            wire:model="selected"
            :row-decoration="['unselectable' => fn($guest) => !$this->isSelectable($guest)]"
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_created_at', $guest)
            {{ $guest->created_at->format('d.m.Y') }}
            @endscope

            @scope('cell_status', $guest)
            @if($guest->trashed())
                <x-mary-badge class="badge-error badge-outline" :value="__('Deactivated')"/>
            @else
                <x-mary-badge class="badge-success badge-outline" :value="__('Active')"/>
            @endif
            @endscope

            @scope('actions', $guest)
            <flux:dropdown>
                <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" data-test="guest-actions-button-{{$guest->id}}"/>
                <flux:menu>
                    <flux:menu.item :href="route('guest.view', $guest->id)" 
                                    data-test="view-guest-button-{{$guest->id}}"
                                    icon="eye" icon:variant="outline">{{__('View')}}</flux:menu.item>
                    @if($guest->trashed())
                        @can('restore', $guest)
                            <flux:menu.item href="#" wire:click="restore({{$guest->id}})"
                                            data-test="restore-guest-button-{{$guest->id}}"
                                            icon="arrow-path" icon:variant="outline">{{__('Restore')}}</flux:menu.item>
                        @endcan
                    @else
                        @can('update', $guest)
                            <flux:menu.item :href="route('guest.edit', $guest->id)" 
                                            icon="pencil-square" icon:variant="outline"
                                            data-test="edit-guest-button-{{$guest->id}}">{{__('Edit')}}</flux:menu.item>
                        @endcan
                        @can('delete', $guest)
                            <x-universal.confirm-action
                                event="confirm-delete-guest"
                                :payload="[$guest->id]"
                                :title="__('Deactivate guest')"
                                :text="__('Are you sure you want to deactivate this guest?')"
                                confirmDataTest="confirm-deactivate-guest-{{$guest->id}}"
                            >
                                <x-slot:button>
                                    <flux:menu.item data-test="deactivate-guest-button-{{$guest->id}}" icon="x-mark" icon:variant="outline" variant="danger">{{__('Deactivate')}}</flux:menu.item>
                                </x-slot:button>
                            </x-universal.confirm-action>
                        @endcan
                    @endif
                </flux:menu>
            </flux:dropdown>
            @endscope
        </x-mary-table>
    </div>
</div>
