<?php

use App\Models\Group;
use App\Queries\GroupQuery;
use App\Services\GroupService;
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
    public int $perPage = 10;

    public function mount(array $filter = [], bool $useUrlParams = false, int $perPage = 10): void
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
            ['key' => 'users_count', 'label' => __('Members'), 'class' => 'hidden xl:table-cell text-center'],
            ['key' => 'creator_name', 'label' => __('Created by'), 'sortable' => false, 'disableLink' => true],
            ['key' => 'is_public', 'label' => __('Public')],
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
        $queryHelper = new GroupQuery();
        return [
            'groups' => $queryHelper->applyPermissionScope(
                $queryHelper->query($this->getQueryParams()),
                'group_user',
                null,
                'id'
            )
                ->with('creator')
                ->paginate(
                    perPage: $this->perPage,
                    pageName: 'group-page'
                )
        ];
    }

    #[On('confirm-delete-group')]
    public function delete(Group $group): void
    {
        $service = app(GroupService::class);
        $result = $service->destroy($group);
        $result->dispatch();
    }

    public function restore(int $id): void
    {
        $group = Group::withTrashed()->findOrFail($id);
        $service = app(GroupService::class);
        $result = $service->restore($group);
        $result->dispatch();
    }

    protected function bulkActionService(): object
    {
        return app(GroupService::class);
    }

    protected function bulkActionModel(): string
    {
        return Group::class;
    }

    #[On('update-filter-group-table')]
    public function updateFilter(string $name, mixed $value): void
    {
        $this->filter['filter'][$name] = $value;
        if (blank($value)) {
            unset($this->filter['filter'][$name]);
        }
        $this->updateHeaders();
        $this->resetPage('group-page');
    }

    #[On('bulk-restore-groups')]
    public function handleBulkRestore(): void
    {
        $this->bulkRestore();
    }

    #[On('bulk-delete-groups')]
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
        event="bulk-delete-groups"
        restore-event="bulk-restore-groups"
        :label="__('Selected groups')"
        :confirm-title="__('Deactivate groups')"
        :confirm-text="__('Are you sure you want to deactivate selected groups?')"
        :restore-title="__('Restore groups')"
        :restore-text="__('Are you sure you want to restore selected groups?')"
        :button-label="__('Deactivate')"
        button-icon="o-x-mark"
    />

    <div class="relative">
        <div wire:loading
             class="absolute inset-0 bg-white/50 dark:bg-base-100/50 z-10 backdrop-blur-sm flex items-center justify-center rounded-lg"></div>

        <x-mary-table
            wire:key="group-table-{{ md5(serialize($this->filter)) }}"
            :headers="$headers"
            :sort-by="$sortBy"
            :rows="$groups"
            :link="route('group.view', ['group' => '[id]'])"
            selectable
            wire:model="selected"
            :row-decoration="['unselectable' => fn($group) => !$this->isSelectable($group)]"
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_users_count', $group)
            <div class="text-center font-medium">
                {{ $group->users_count }}
            </div>
            @endscope

            @scope('cell_is_public', $group)
            @if($group->is_public)
                <x-mary-badge class="badge-success badge-outline" :value="__('Public')"/>
            @else
                <x-mary-badge class="badge-warning badge-outline" :value="__('Private')"/>
            @endif
            @endscope

            @scope('cell_creator_name', $group)
            @if($group->creator)
                <flux:link :href="route('user.view', $group->creator->id)">{{ $group->creator->name }}</flux:link>
            @else
                <span class="text-zinc-400">—</span>
            @endif
            @endscope

            @scope('cell_created_at', $group)
            {{ $group->created_at->format('d.m.Y') }}
            @endscope

            @scope('cell_status', $group)
            @if($group->trashed())
                <x-mary-badge class="badge-error badge-outline" :value="__('Deactivated')"/>
            @else
                <x-mary-badge class="badge-success badge-outline" :value="__('Active')"/>
            @endif
            @endscope

            @scope('actions', $group)
            <flux:dropdown>
                <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" data-test="group-actions-button-{{$group->id}}"/>
                <flux:menu>
                    <flux:menu.item :href="route('group.view', $group->id)" 
                                    data-test="view-group-button-{{$group->id}}"
                                    icon="eye" icon:variant="outline">{{__('View')}}</flux:menu.item>
                    @if($group->trashed())
                        @can('restore', $group)
                            <flux:menu.item href="#" wire:click="restore({{$group->id}})"
                                            data-test="restore-group-button-{{$group->id}}"
                                            icon="arrow-path" icon:variant="outline">{{__('Restore')}}</flux:menu.item>
                        @endcan
                    @else
                        @can('update', $group)
                            <flux:menu.item :href="route('group.edit', $group->id)"
                                            data-test="edit-group-button-{{$group->id}}"
                                            icon="pencil-square" icon:variant="outline">{{__('Edit')}}</flux:menu.item>
                        @endcan
                        @can('delete', $group)
                            <x-universal.confirm-action
                                event="confirm-delete-group"
                                :payload="[$group->id]"
                                :title="__('Deactivate group')"
                                :text="__('Are you sure you want to deactivate this group?')"
                                confirmDataTest="confirm-deactivate-group-{{$group->id}}"
                            >
                                <x-slot:button>
                                    <flux:menu.item data-test="deactivate-group-button-{{$group->id}}" icon="x-mark" icon:variant="outline" variant="danger">{{__('Deactivate')}}</flux:menu.item>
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
