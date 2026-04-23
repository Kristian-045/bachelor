<?php

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use App\Queries\ReservationQuery;
use App\Services\ReservationService;
use App\Services\SettingService;
use App\Livewire\Traits\HasBulkActions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new class extends Component {
    use WithPagination, HasBulkActions;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'start_time', 'direction' => 'desc'];
    public bool $useUrlParams = false;
    public int $perPage = 7;
    public bool $guestVerificationEnabled = true;

    public function mount(array $filter = [], bool $useUrlParams = false, int $perPage = 7): void
    {
        $this->filter = $filter;
        $this->useUrlParams = $useUrlParams;
        $this->perPage = $perPage;
        $this->guestVerificationEnabled = app(SettingService::class)->get('guest_email_verification_enabled', true);

        if ($this->useUrlParams) {
            $this->filter['filter'] = request()->query();
        }

        $this->updateHeaders();
    }

    public function updateHeaders(): void
    {
        $this->headers = [
            ['key' => 'id', 'label' => '#', 'hidden' => true],
            ['key' => 'sport_field_name', 'label' => __('Sport field'), 'disableLink' => true],
            ['key' => 'reserver_name', 'label' => __('Reserver'), 'disableLink' => true],
            ['key' => 'type', 'label' => __('Type'), 'class' => 'hidden xl:table-cell'],
            [
                'key' => 'verified',
                'label' => __('Verified'),
                'sortable' => false,
                'hidden' => !$this->guestVerificationEnabled
            ],
            ['key' => 'date', 'label' => __('Date'), 'sortBy' => 'start_time'],
            ['key' => 'time', 'label' => __('Time'), 'sortable' => false],
            ['key' => 'total_cost', 'label' => __('Cost'), 'class' => 'hidden xl:table-cell'],
        ];
    }

    public function with(): array
    {
        $queryHelper = new ReservationQuery();
        return [
            'query' => $queryHelper->applyPermissionScope($queryHelper->query($this->getQueryParams()), 'reservation')
                ->with(['reserver', 'sportField'])
                ->paginate(
                    perPage: $this->perPage,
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

    #[On('confirm-delete-reservation')]
    public function delete(Reservation $reservation): void
    {
        $service = app(ReservationService::class);
        $result = $service->destroy($reservation);
        
        $result->dispatch();
    }

    protected function bulkActionService(): object
    {
        return app(ReservationService::class);
    }

    protected function bulkActionModel(): string
    {
        return Reservation::class;
    }

    #[On('bulk-delete-reservations')]
    public function deleteSelected(): void
    {
        $this->bulkDelete();
    }
}
?>
<div>
    <x-table.bulk-actions
        wire:model="selected"
        event="bulk-delete-reservations"
        :label="__('Selected reservations')"
    />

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
            :row-decoration="['unselectable' => fn($reservation) => !$this->isSelectable($reservation)]"
            show-empty-text
            :empty-text="__('No records found').'.'"
            with-pagination>

            @scope('cell_reserver_name', $reservation)
            <div class="flex flex-col">
                <div class="flex items-center gap-1">
                    <x-mary-icon
                        :name="match($reservation->reserver_type_name) {
                            'User' => 'o-user',
                            'Group' => 'o-user-group',
                            'Guest' => 'o-user-plus',
                            default => 'o-user'
                        }"
                        class="w-4 h-4 text-zinc-400"
                    />
                    <flux:link :href="$reservation->reserver_link">{{$reservation->reserver_name}}</flux:link>
                </div>
                @if(($reservation->reserver instanceof User || $reservation->reserver instanceof Guest) && $reservation->reserver->email)
                    <span
                        class="text-xs text-zinc-500 dark:text-zinc-400 pl-5">{{ $reservation->reserver->email }}</span>
                @elseif(($reservation->reserver instanceof User || $reservation->reserver instanceof Guest) && $reservation->reserver->phone)
                    <span
                        class="text-xs text-zinc-500 dark:text-zinc-400 pl-5">{{ $reservation->reserver->phone }}</span>
                @endif
            </div>
            @endscope

            @scope('cell_sport_field_name',$reservation)
            <flux:link
                :href="route('sport-field.view',$reservation->sport_field_id)">{{$reservation->sport_field_name}}</flux:link>
            @endscope

            @scope('cell_type', $reservation)
            {{ __("reservation_{$reservation->type->name}") }}
            @endscope

            @scope('cell_verified', $reservation)
            @if($reservation->verified_at)
                <flux:icon name="check-circle" class="text-green-500" variant="mini"/>
            @else
                <flux:icon name="x-circle" class="text-red-500" variant="mini"/>
            @endif
            @endscope

            @scope('cell_time', $reservation)
            <span class="whitespace-nowrap">
                {{ $reservation->start_time->format('H:i') }} - {{ $reservation->end_time->format('H:i') }}
            </span>
            @endscope

            @scope('cell_total_cost', $reservation)
            <span class="font-medium">{{ number_format($reservation->total_cost, 2, ',', ' ') }} €</span>
            @endscope

            @scope('actions', $reservation)
            <flux:dropdown>
                <x-mary-button icon="o-ellipsis-horizontal" class="btn-sm" data-test="row-actions-{{ $reservation->id }}"></x-mary-button>
                <flux:menu>
                    <flux:menu.item :href="route('reservation.view',$reservation->id)"
                                    data-test="view-row-btn-{{ $reservation->id }}"
                                    icon="eye" icon:variant="outline">{{__('View')}}</flux:menu.item>
                    @can('edit',$reservation)
                        <flux:menu.item :href="route('reservation.edit',$reservation->id)"
                                        data-test="edit-row-btn-{{ $reservation->id }}"
                                        icon="pencil-square" icon:variant="outline">{{__('Edit')}}</flux:menu.item>
                    @endcan
                    @can('delete',$reservation)
                        <x-universal.confirm-action
                            event="confirm-delete-reservation"
                            :payload="[$reservation->id]"
                            :title="__('Delete reservation')"
                            :text="__('Are you sure you want to delete this reservation?')"
                            confirmDataTest="confirm-delete-row-btn-{{ $reservation->id }}"
                        >
                            <x-slot:button>
                                <flux:menu.item icon="trash" icon:variant="outline"
                                                data-test="delete-row-btn-{{ $reservation->id }}"
                                                variant="danger">{{__('Delete')}}</flux:menu.item>
                            </x-slot:button>
                        </x-universal.confirm-action>
                    @endcan
                </flux:menu>
            </flux:dropdown>
            @endscope
        </x-mary-table>
    </div>
</div>
