<?php

use App\Models\Reservation;
use App\Queries\ReservationQuery;
use App\Services\ReservationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];
    public bool $useUrlParams = false;
    public array $selected = [];

    public function mount(array $filter = [], bool $useUrlParams = false): void
    {
        $this->filter = $filter;
        $this->useUrlParams = $useUrlParams;

        if ($this->useUrlParams) {
            $this->filter['filter'] = request()->query();
        }

        $this->headers = [
            ['key' => 'id', 'label' => '#', 'hidden' => true],
            ['key' => 'sport_field_name', 'label' => __('Sport field'), 'disableLink' => true],
            ['key' => 'reserver_name', 'label' => __('Reserver'), 'disableLink' => true],
            ['key' => 'type', 'label' => __('Reservation type')],
            ['key' => 'date', 'label' => __('Date'), 'sortBy' => 'start_time'],
            ['key' => 'start_time_only', 'label' => __('Start time'), 'sortable' => false],
            ['key' => 'end_time_only', 'label' => __('End time'), 'sortable' => false],
        ];
    }

    public function with(): array
    {
        return [
            'query' => (new ReservationQuery())
                ->query($this->filter)
                ->orderBy(...array_values($this->sortBy))
                ->withAggregate('sportField', 'name')
                ->withAggregate('sportField', 'id')
                ->with([
                    'reserver'
                ])
                ->paginate(
                    perPage: 7,
                    pageName: 'reservation-page'
                )
        ];
    }

    #[On('update-filter-reservation-table')]
    public function updateFilter($name, $value): void
    {
        $this->filter['filter'][$name] = $value;
        if (blank($value)) {
            unset($this->filter['filter'][$name]);
        }
    }


    public function delete(Reservation $reservation): void
    {
        $service = app(ReservationService::class);
        $result = $service->destroy($reservation);
        $this->toast(...$result->toToast());
    }

    #[On('bulk-delete-reservations')]
    public function deleteSelected(): void
    {
        $service = app(ReservationService::class);
        $count = count($this->selected);

        $successCount = 0;

        foreach ($this->selected as $id) {
            $reservation = Reservation::find($id);
            if ($reservation) {
                $result = $service->destroy($reservation);
                if ($result->isSuccess()) {
                    $successCount++;
                }
            }
        }

        $this->selected = [];

        if ($successCount === $count) {
            $this->success(__('Selected reservations deleted successfully'));
        } elseif ($successCount > 0) {
            $this->warning(__(':count of :total reservations deleted', ['count' => $successCount, 'total' => $count]));
        } else {
            $this->error(__('Failed to delete selected reservations'));
        }
    }
}
?>
<div x-data="{
    selected: @entangle('selected'),
    get selectedCount() { return this.selected.length }
}">
    <div 
        x-show="selectedCount > 0" 
        x-cloak
        x-transition:enter="transition ease-out duration-300"        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="mb-4 p-3 bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-700 rounded-xl flex justify-between items-center shadow-sm"
    >
        <div class="flex items-center gap-3 px-2">
            <x-mary-icon name="o-check-circle" class="w-5 h-5 text-base-content/70"/>
            <span class="font-semibold text-base-content">{{ __('Selected reservations') }}</span>
        </div>

        <div class="flex gap-2">
            <x-mary-button
                icon="o-x-mark"
                class="btn-ghost btn-sm"
                :label="__('Clear')"
                @click="selected = []"
            />
            <div>
                <livewire:components.universal.confirm-action
                    wire:key="bulk-delete-reservations"
                    event="bulk-delete-reservations"
                    :title="__('Delete selected reservations')"
                    :text="__('Are you sure you want to delete selected reservations?')"
                    button-class="btn-error btn-sm"
                    icon="o-trash"
                    :button-label="__('Delete')"
                />
            </div>
        </div>
    </div>
    <div class="relative">
        <div wire:loading
             class="absolute inset-0 bg-white/50 dark:bg-base-100/50 z-10 backdrop-blur-sm flex items-center justify-center rounded-lg"></div>

        <x-mary-table
            :headers="$headers"
            :sort-by="$sortBy"
            :rows="$query"
            :link="route('reservation.view', ['reservation' => '[id]'])"
            selectable
            wire:model="selected"
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_reserver_name', $reservation)
            <flux:link :href="$reservation->reserver_link">{{$reservation->reserver_name}}</flux:link>
            @endscope

            @scope('cell_sport_field_name',$reservation)
            <flux:link
                :href="route('sport-field.view',$reservation->sport_field_id)">{{$reservation->sport_field_name}}</flux:link>
            @endscope

            @scope('cell_type', $reservation)
            {{ __("reservation_{$reservation->type->name}") }}
            @endscope

            @scope('actions', $reservation)
            <flux:dropdown>
                <x-mary-button icon="o-ellipsis-horizontal" class="btn-sm"></x-mary-button>
                <flux:menu>
                    <flux:menu.item :href="route('reservation.view',$reservation->id)"
                                    icon="eye">{{__('View')}}</flux:menu.item>
                    @can('edit',$reservation)
                        <flux:menu.item :href="route('reservation.edit',$reservation->id)"
                                        icon="pencil-square">{{__('Edit')}}</flux:menu.item>
                    @endcan
                    @can('delete',$reservation)
                        <flux:menu.item href="#" wire:click="delete({{$reservation->id}})"
                                        icon="trash" variant="danger">{{__('Delete')}}</flux:menu.item>
                    @endcan
                </flux:menu>
            </flux:dropdown>
            @endscope
        </x-mary-table>
    </div>
</div>
