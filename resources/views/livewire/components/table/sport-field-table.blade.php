<?php

use App\Models\SportField;
use App\Queries\SportFieldQuery;
use App\Services\SportFieldService;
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
            ['key' => 'capacity', 'label' => __('Capacity'), 'class' => 'text-center', 'sortable' => true],
            ['key' => 'hourly_rate', 'label' => __('Hourly rate'), 'class' => 'text-right', 'sortable' => true],
            ['key' => 'created_at', 'label' => __('Created at')],
        ];
    }

    public function with(): array
    {
        return [
            'sportFields' => (new SportFieldQuery())
                ->query($this->getQueryParams())
                ->paginate(
                    perPage: 10,
                    pageName: 'sport-field-page'
                )
        ];
    }

    #[On('confirm-delete-sport-field')]
    public function delete(SportField $sportField): void
    {
        $service = app(SportFieldService::class);
        $result = $service->destroy($sportField);
        $result->dispatch();
    }

    protected function bulkActionService(): object
    {
        return app(SportFieldService::class);
    }

    protected function bulkActionModel(): string
    {
        return SportField::class;
    }

    #[On('update-filter-sport-field-table')]
    public function updateFilter(string $name, mixed $value): void
    {
        $this->filter['filter'][$name] = $value;
        if (blank($value)) {
            unset($this->filter['filter'][$name]);
        }
        $this->resetPage('sport-field-page');
    }

    #[On('bulk-delete-sport-fields')]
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
        event="bulk-delete-sport-fields"
        :label="__('Selected sport fields')"
        :confirm-title="__('Delete sport fields')"
        :confirm-text="__('Are you sure you want to delete selected sport fields?')"
    />

    <div class="relative">
        <div wire:loading
             class="absolute inset-0 bg-white/50 dark:bg-base-100/50 z-10 backdrop-blur-sm flex items-center justify-center rounded-lg"></div>

        <x-mary-table
            wire:key="sport-field-table-{{ md5(serialize($this->filter)) }}"
            :headers="$headers"
            :sort-by="$sortBy"
            :rows="$sportFields"
            :link="route('sport-field.view', ['sport_field' => '[id]'])"
            selectable
            wire:model="selected"
            :row-decoration="['unselectable' => fn($sportField) => !$this->isSelectable($sportField)]"
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_hourly_rate', $sportField)
            {{ number_format($sportField->hourly_rate, 2) }} €
            @endscope

            @scope('cell_created_at', $sportField)
            {{ $sportField->created_at->format('d.m.Y') }}
            @endscope

            @scope('actions', $sportField)
            <flux:dropdown>
                <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" data-test="sport-field-actions-button-{{$sportField->id}}"/>
                <flux:menu>
                    <flux:menu.item :href="route('sport-field.view', $sportField->id)" 
                                    data-test="view-sport-field-button-{{$sportField->id}}"
                                    icon="eye" icon:variant="outline">{{__('View')}}</flux:menu.item>
                    @can('update', $sportField)
                        <flux:menu.item :href="route('sport-field.edit', $sportField->id)"
                                        data-test="edit-sport-field-button-{{$sportField->id}}"
                                        icon="pencil-square" icon:variant="outline">{{__('Edit')}}</flux:menu.item>
                    @endcan
                    @can('delete', $sportField)
                        <x-universal.confirm-action
                            event="confirm-delete-sport-field"
                            :payload="[$sportField->id]"
                            :title="__('Delete sport field')"
                            :text="__('Are you sure you want to delete this sport field?')"
                            confirmDataTest="confirm-delete-sport-field-{{$sportField->id}}"
                        >
                            <x-slot:button>
                                <flux:menu.item data-test="delete-sport-field-button-{{$sportField->id}}" icon="trash" icon:variant="outline" variant="danger">{{__('Delete')}}</flux:menu.item>
                            </x-slot:button>
                        </x-universal.confirm-action>
                    @endcan
                </flux:menu>
            </flux:dropdown>
            @endscope
        </x-mary-table>
    </div>
</div>
