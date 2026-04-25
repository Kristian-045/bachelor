<?php

use App\Models\User;
use App\Queries\UserQuery;
use App\Services\UserService;
use App\Services\SettingService;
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
    public bool $emailVerificationEnabled = true;

    public function mount(array $filter = [], bool $useUrlParams = false, int $perPage = 7): void
    {
        $this->filter = $filter;
        $this->useUrlParams = $useUrlParams;
        $this->perPage = $perPage;
        $this->emailVerificationEnabled = app(SettingService::class)->get('email_verification_enabled', true);

        if ($this->useUrlParams) {
            $this->filter['filter'] = request()->query();
        }

        $this->updateHeaders();
    }

    public function updateHeaders(): void
    {
        $this->headers = [
            ['key' => 'name', 'label' => __('Name')],
            ['key' => 'email', 'label' => __('Email Address')],
            ['key' => 'phone', 'label' => __('Phone number'), 'sortable' => false],
            [
                'key' => 'verified',
                'label' => __('Verified'),
                'sortable' => false,
                'hidden' => !$this->emailVerificationEnabled
            ],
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
                ->query($this->getQueryParams())
                ->paginate(
                    perPage: $this->perPage,
                    pageName: 'user-page'
                )
        ];
    }

    #[On('confirm-delete-user')]
    public function delete(User $user): void
    {
        $service = app(UserService::class);
        $result = $service->destroy($user);
        $result->dispatch();
    }

    public function restore(int $id): void
    {
        $user = User::withTrashed()->findOrFail($id);
        $service = app(UserService::class);
        $result = $service->restore($user);
        $result->dispatch();
    }

    protected function bulkActionService(): object
    {
        return app(UserService::class);
    }

    protected function bulkActionModel(): string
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

    #[On('bulk-restore-users')]
    public function handleBulkRestore(): void
    {
        $this->bulkRestore();
    }

    #[On('bulk-delete-users')]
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
        event="bulk-delete-users"
        restore-event="bulk-restore-users"
        :label="__('Selected users')"
        :confirm-title="__('Deactivate users')"
        :confirm-text="__('Are you sure you want to deactivate selected users?')"
        :restore-title="__('Restore users')"
        :restore-text="__('Are you sure you want to restore selected users?')"
        :button-label="__('Deactivate')"
        button-icon="o-x-mark"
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
            :row-decoration="['unselectable' => fn($user) => !$this->isSelectable($user)]"
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_created_at', $user)
            {{ $user->created_at->format('d.m.Y') }}
            @endscope

            @scope('cell_verified', $user)
            @if($user->hasVerifiedEmail())
                <flux:icon name="check-circle" class="text-green-500" variant="mini"/>
            @else
                <flux:icon name="x-circle" class="text-red-500" variant="mini"/>
            @endif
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
                <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" data-test="user-actions-button-{{$user->id}}"/>
                <flux:menu>
                    <flux:menu.item :href="route('user.view', $user->id)" 
                                    data-test="view-user-button-{{$user->id}}"
                                    icon="eye" icon:variant="outline">{{__('View')}}</flux:menu.item>
                    @can('update', $user)
                        <flux:menu.item :href="route('user.edit', $user->id)" 
                                        data-test="edit-user-button-{{$user->id}}"
                                        icon="pencil-square" icon:variant="outline">{{__('Edit')}}</flux:menu.item>
                    @endcan
                    @if($user->trashed())
                        @can('restore', $user)
                            <flux:menu.item href="#" wire:click="restore({{$user->id}})"
                                            data-test="restore-user-button-{{$user->id}}"
                                            icon="arrow-path" icon:variant="outline">{{__('Restore')}}</flux:menu.item>
                        @endcan
                    @else
                        @can('delete', $user)
                            <x-universal.confirm-action
                                event="confirm-delete-user"
                                :payload="[$user->id]"
                                :title="__('Deactivate user')"
                                :text="__('Are you sure you want to deactivate this user?')"
                                confirmDataTest="confirm-deactivate-user-{{$user->id}}"
                            >
                                <x-slot:button>
                                    <flux:menu.item data-test="deactivate-user-button-{{$user->id}}" icon="x-mark" icon:variant="outline" variant="danger">{{__('Deactivate')}}</flux:menu.item>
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
