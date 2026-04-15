<?php

use App\Models\User;
use App\Queries\UserQuery;
use App\Services\UserService;
use App\Livewire\Traits\HasBulkDelete;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast, HasBulkDelete;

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

        $this->updateHeaders();
    }

    public function updateHeaders(): void
    {
        $this->headers = [
            ['key' => 'index', 'label' => '#', 'sortable' => false],
            ['key' => 'name', 'label' => __('Name')],
            ['key' => 'email', 'label' => __('Email Address')],
            ['key' => 'phone', 'label' => __('Phone number')],
            [
                'key' => 'status',
                'label' => __('Status'),
                'sortable' => false,
                'hidden' => data_get($this->filter, 'filter.trashed') !== 'with'
            ],
            ['key' => 'created_at', 'label' => __('Joined at')],
        ];
    }

    public function with(): array
    {
        return [
            'users' => (new UserQuery())
                ->query($this->filter)
                ->orderBy(...array_values($this->sortBy))
                ->paginate(
                    perPage: 10,
                    pageName: 'user-page'
                )
        ];
    }

    public function delete(User $user): void
    {
        $service = app(UserService::class);
        $result = $service->destroy($user);
        $this->toast(...$result->toToast());
    }

    public function restore(int $id): void
    {
        $user = User::withTrashed()->findOrFail($id);
        $service = app(UserService::class);
        $result = $service->restore($user);
        $this->toast(...$result->toToast());
    }

    protected function bulkDeleteService(): object
    {
        return app(UserService::class);
    }

    protected function bulkDeleteModel(): string
    {
        return User::class;
    }

    #[On('update-filter-user-table')]
    public function updateFilter(string $name, mixed $value): void
    {
        $this->filter['filter'][$name] = $value;
        if (blank($value)) {
            unset($this->filter['filter'][$name]);
        }
        $this->updateHeaders();
        $this->resetPage('user-page');
    }

    public function deleteSelected(): void
    {
        $users = User::whereIn('id', $this->selected)->get();
        $activeUsers = $users->filter(fn($u) => !$u->trashed());

        if ($activeUsers->isEmpty()) {
            return;
        }

        $service = $this->bulkDeleteService();
        $successCount = 0;
        foreach ($activeUsers as $user) {
            $result = $service->destroy($user);
            if ($result->isSuccess()) {
                $successCount++;
            }
        }

        $this->success(__('Users deactivated successfully'));
    }

    public function restoreSelected(): void
    {
        $users = User::withTrashed()->whereIn('id', $this->selected)->get();
        $trashedUsers = $users->filter(fn($u) => $u->trashed());

        if ($trashedUsers->isEmpty()) {
            return;
        }

        $service = app(UserService::class);
        $successCount = 0;
        foreach ($trashedUsers as $user) {
            $result = $service->restore($user);
            if ($result->isSuccess()) {
                $successCount++;
            }
        }

        $this->success(__('Users restored successfully'));
    }

    #[On('bulk-restore-users')]
    public function handleBulkRestore(): void
    {
        $this->restoreSelected();
    }

    #[On('bulk-delete-users')]
    public function handleBulkDelete(): void
    {
        $this->deleteSelected();
    }

    public function clearSelection(): void
    {
        $this->selected = [];
    }
}; ?>

<div>
    <x-table.bulk-actions
        wire:model="selected"
        event="bulk-delete-users"
        restore-event="bulk-restore-users"
        :label="__('Selected users')"
        :confirm-title="__('Deactivate users')"
        :confirm-text="__('Are you sure you want to deactivate selected users?')"
        :restore-title="__('Restore users')"
        :restore-text="__('Are you sure you want to restore selected users?')"
    />

    <div class="relative">
        <div wire:loading
             class="absolute inset-0 bg-white/50 dark:bg-base-100/50 z-10 backdrop-blur-sm flex items-center justify-center rounded-lg"></div>

        <x-mary-table
            wire:key="user-table-{{ md5(serialize($this->filter)) }}"
            :headers="$headers"
            :sort-by="$sortBy"
            :rows="$users"
            :link="route('user.view', ['user' => '[id]'])"
            selectable
            wire:model="selected"
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_created_at', $user)
            {{ $user->created_at->format('d.m.Y') }}
            @endscope

            @scope('cell_status', $user)
            @if($user->trashed())
                <x-mary-badge class="badge-error badge-outline" :value="__('Deactivated')"/>
            @else
                <x-mary-badge class="badge-success badge-outline" :value="__('Active')"/>
            @endif
            @endscope

            @scope('actions', $user)
            <flux:dropdown>
                <x-mary-button icon="o-ellipsis-horizontal" class="btn-sm"></x-mary-button>
                <flux:menu>
                    <flux:menu.item :href="route('user.view', $user->id)" icon="eye">{{__('View')}}</flux:menu.item>
                    @if($user->trashed())
                        @can('restore', $user)
                            <flux:menu.item href="#" wire:click="restore({{$user->id}})"
                                            icon="arrow-path">{{__('Restore')}}</flux:menu.item>
                        @endcan
                    @else
                        @can('delete', $user)
                            <flux:menu.item href="#" wire:click="delete({{$user->id}})"
                                            icon="trash" variant="danger">{{__('Delete')}}</flux:menu.item>
                        @endcan
                    @endif
                </flux:menu>
            </flux:dropdown>
            @endscope
        </x-mary-table>
    </div>
</div>
