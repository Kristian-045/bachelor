<?php

use App\Models\Guest;
use App\Queries\GuestQuery;
use App\Services\GuestService;
use App\Livewire\Traits\HasBulkActions;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast, HasBulkActions;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'name', 'direction' => 'asc'];
    public bool $useUrlParams = false;

    public function mount(array $filter = [], bool $useUrlParams = false): void
    {
        $this->filter = $filter;
        $this->useUrlParams = $useUrlParams;

        if ($this->useUrlParams) {
            $this->filter['filter'] = request()->query();
        }

        $this->headers = [
            ['key' => 'id', 'label' => '#', 'hidden' => true],
            ['key' => 'name', 'label' => __('Name')],
            ['key' => 'email', 'label' => __('Email')],
            ['key' => 'phone', 'label' => __('Phone number'), 'sortable' => false],
            ['key' => 'created_at', 'label' => __('Created at')],
        ];
    }

    public function with(): array
    {
        return [
            'guests' => (new GuestQuery())
                ->query($this->getQueryParams())
                ->paginate(
                    perPage: 10,
                    pageName: 'guest-page'
                )
        ];
    }

    public function delete(Guest $guest): void
    {
        $service = app(GuestService::class);
        $result = $service->destroy($guest);
        $this->toast(...$result->toToast());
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
        $this->resetPage('guest-page');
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
        :label="__('Selected guests')"
        :confirm-title="__('Delete guests')"
        :confirm-text="__('Are you sure you want to delete selected guests?')"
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
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_created_at', $guest)
            {{ $guest->created_at->format('d.m.Y') }}
            @endscope

            @scope('actions', $guest)
            <flux:dropdown>
                <x-mary-button icon="o-ellipsis-horizontal" class="btn-sm"></x-mary-button>
                <flux:menu>
                    <flux:menu.item :href="route('guest.view', $guest->id)" icon="eye">{{__('View')}}</flux:menu.item>
                    @can('update', $guest)
                        <flux:menu.item href="#" icon="pencil-square">{{__('Edit')}}</flux:menu.item>
                    @endcan
                    @can('delete', $guest)
                        <flux:menu.item href="#" wire:click="delete({{$guest->id}})"
                                        icon="trash" variant="danger">{{__('Delete')}}</flux:menu.item>
                    @endcan
                </flux:menu>
            </flux:dropdown>
            @endscope
        </x-mary-table>
    </div>
</div>
