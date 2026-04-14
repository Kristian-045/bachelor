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

        $this->headers = [
            ['key' => 'id', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'name', 'label' => __('Name')],
            ['key' => 'email', 'label' => __('Email Address')],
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
        $this->resetPage('user-page');
    }

    #[On('bulk-delete-users')]
    public function deleteSelected(): void
    {
        $this->bulkDelete();
    }

    public function clearSelection(): void
    {
        $this->selected = [];
    }
}
?>
<div>
    <x-table.bulk-actions
        wire:model="selected"
        event="bulk-delete-users"
        :label="__('Selected users')"
    />

    <div class="relative">
        <div wire:loading
             class="absolute inset-0 bg-white/50 dark:bg-base-100/50 z-10 backdrop-blur-sm flex items-center justify-center rounded-lg"></div>

        <x-mary-table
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

            @scope('actions', $user)
            <flux:dropdown>
                <x-mary-button icon="o-ellipsis-horizontal" class="btn-sm"></x-mary-button>
                <flux:menu>
                    <flux:menu.item :href="route('user.view', $user->id)" icon="eye">{{__('View')}}</flux:menu.item>
                    @can('delete', $user)
                        <flux:menu.item href="#" wire:click="delete({{$user->id}})"
                                        icon="trash" variant="danger">{{__('Delete')}}</flux:menu.item>
                    @endcan
                </flux:menu>
            </flux:dropdown>
            @endscope
        </x-mary-table>
    </div>
</div>
