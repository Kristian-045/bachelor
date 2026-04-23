<?php

use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Queries\ReservationTemplateQuery;
use App\Services\ReservationTemplateService;
use App\Livewire\Traits\HasBulkActions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination, HasBulkActions;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];
    public bool $useUrlParams = false;
    public int $perPage = 7;
    public bool $showReserver = true;

    public function mount(array $filter = [], bool $useUrlParams = false, int $perPage = 7, bool $showReserver = true): void
    {
        $this->filter = $filter;
        $this->useUrlParams = $useUrlParams;
        $this->perPage = $perPage;
        $this->showReserver = $showReserver;

        if ($this->useUrlParams) {
            $this->filter['filter'] = request()->query();
        }

        $this->headers = [
            ['key' => 'id', 'label' => '#', 'hidden' => true],
            ['key' => 'title', 'label' => __('Title')],
            ['key' => 'from_date', 'label' => __('From date')],
            ['key' => 'until_date', 'label' => __('Until date')],
            ['key' => 'reserver_name', 'label' => __('Reserver'), 'sortable' => false, 'hidden' => !$this->showReserver],
            ['key' => 'details', 'label' => __('Details'), 'sortable' => false],
        ];
    }

    public function with(): array
    {
        $queryHelper = new ReservationTemplateQuery();
        $query = $queryHelper->applyPermissionScope($queryHelper->query($this->filter), 'reservation_template')
            ->orderBy(...array_values($this->sortBy))
            ->with(['sportField', 'creator'])
            ->paginate(
                perPage: $this->perPage,
            );

        ReservationTemplate::eagerLoadReservers($query->items());

        return [
            'query' => $query
        ];
    }

    #[On('reservation-template-refresh')]
    public function reload(): void
    {
    }

    #[On('update-filter-reservation-table')]
    public function updateFilter($name, $value): void
    {
        $this->filter['filter'][$name] = $value;
        if (blank($value)) {
            unset($this->filter['filter'][$name]);
        }
    }

    #[On('confirm-delete-reservation-template')]
    public function delete(ReservationTemplate $template, bool $with_reservations = false): void
    {
        $service = app(ReservationTemplateService::class);
        $result = $with_reservations
            ? $service->destroyWithReservations($template)
            : $service->destroy($template);

        $this->dispatch('calendar-refresh');
        $result->dispatch();
    }

    protected function bulkActionService(): object
    {
        return app(ReservationTemplateService::class);
    }

    protected function bulkActionModel(): string
    {
        return ReservationTemplate::class;
    }

    #[On('bulk-delete-reservation-templates')]
    public function deleteSelected(): void
    {
        $this->bulkDelete();
        $this->dispatch('calendar-refresh');
    }

    #[On('bulk-delete-reservation-templates-with-reservations')]
    public function deleteSelectedWithReservations(): void
    {
        $this->bulkDeleteWithReservations();
        $this->dispatch('calendar-refresh');
    }

}
?>
<div>
    <x-table.reservation-template-bulk-actions
        wire:model="selected"
        delete-event="bulk-delete-reservation-templates"
        delete-with-reservations-event="bulk-delete-reservation-templates-with-reservations"
    />

    <x-mary-table
        :headers="$headers"
        :sort-by="$sortBy"
        :rows="$query"
        selectable
        wire:model="selected"
        :row-decoration="['unselectable' => fn($template) => !$this->isSelectable($template)]"
        show-empty-text
        :empty-text="__('No records found').'.'"
        with-pagination>
        @scope('cell_title', $template)
        {{ $template->title ?? '-'}}
        @endscope
        @scope('cell_from_date', $template)
        {{ $template->from_date_formatted }}
        @endscope

        @scope('cell_until_date', $template)
        {{ $template->until_date_formatted }}
        @endscope

        @scope('cell_reserver_name', $template)
        <div class="flex flex-col">
            <div class="flex items-center gap-1">
                <x-mary-icon
                    :name="match($template->reserver_type_name) {
                            'User' => 'o-user',
                            'Group' => 'o-user-group',
                            'Guest' => 'o-user-plus',
                            default => 'o-user'
                        }"
                    class="w-4 h-4 text-zinc-400"
                />
                <flux:link :href="$template->reserver_link">{{$template->reserver_name}}</flux:link>
            </div>
            @if(($template->reserver instanceof \App\Models\User || $template->reserver instanceof \App\Models\Guest) && $template->reserver->email)
                <span
                    class="text-xs text-zinc-500 dark:text-zinc-400 pl-5">{{ $template->reserver->email }}</span>
            @elseif(($template->reserver instanceof \App\Models\User || $template->reserver instanceof \App\Models\Guest) && $template->reserver->phone)
                <span
                    class="text-xs text-zinc-500 dark:text-zinc-400 pl-5">{{ $template->reserver->phone }}</span>
            @endif
        </div>
        @endscope

        @scope('actions', $template)
        @canany(['edit', 'delete'], $template)
            <flux:dropdown>
                <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" data-test="template-actions-button-{{$template->id}}"/>
                <flux:menu>
                    @can('edit', $template)
                        <flux:menu.item :href="route('reservation-template.edit', $template->id)"
                                        data-test="edit-template-button-{{$template->id}}"
                                        icon="pencil-square" icon:variant="outline">{{ __('Edit') }}</flux:menu.item>
                    @endcan
                    @can('delete', $template)
                        <x-universal.confirm-action
                            event="confirm-delete-reservation-template"
                            :payload="[$template->id]"
                            :title="__('Delete template')"
                            :text="__('Are you sure you want to delete this template?')"
                            confirmDataTest="confirm-delete-template-{{$template->id}}"
                        >
                            <x-slot:button>
                                <flux:menu.item data-test="delete-template-button-{{$template->id}}" icon="trash" icon:variant="outline" variant="danger">{{ __('Delete') }}</flux:menu.item>
                            </x-slot:button>
                        </x-universal.confirm-action>

                        <x-universal.confirm-action
                            event="confirm-delete-reservation-template"
                            :payload="[$template->id, true]"
                            :title="__('Delete template with reservations')"
                            :text="__('Are you sure you want to delete this template and ALL its reservations?')"
                            confirmDataTest="confirm-delete-template-with-reservations-{{$template->id}}"
                        >
                            <x-slot:button>
                                <flux:menu.item data-test="delete-template-with-reservations-button-{{$template->id}}" icon="trash" icon:variant="outline" variant="danger">{{ __('Delete with reservations') }}</flux:menu.item>
                            </x-slot:button>
                        </x-universal.confirm-action>
                    @endcan
                </flux:menu>
            </flux:dropdown>
        @endcanany
        @endscope

        @scope('cell_details', $template)
        <flux:dropdown position="left" align="center">
            <flux:button icon:trailing="chevron-down">{{__('Details')}}</flux:button>
            <flux:menu>
                <flux:menu.group>
                    <flux:menu.item :href="$template->reserver_link"
                        @class(['pointer-events-none'=> method_exists($template->reserver, 'trashed') && $template->reserver->trashed()])>
                        <div class="flex items-center gap-3 ">
                            <flux:icon.user class="w-5 h-5"/>
                            <div>
                                <div class="flex flex-wrap gap-2">
                                    <flux:heading size="md" class="font-semibold leading-tight">
                                        {{ $template->reserver->name }}
                                    </flux:heading>
                                    @if(method_exists($template->reserver, 'trashed') && $template->reserver->trashed())
                                        <flux:text>({{__('deleted')}})</flux:text>
                                    @endif
                                </div>

                                <flux:text size="sm" class=" mt-0.5">
                                    {{ __($template->reserver_type_name )}}
                                </flux:text>
                            </div>
                        </div>
                    </flux:menu.item>
                </flux:menu.group>

                <flux:menu.group>
                    <flux:menu.item class="gap-3" :href="route('sport-field.view',$template->sportField)">
                        <flux:icon.map-pin class="w-5 h-5"/>
                        {{ $template->sportField->name }}
                    </flux:menu.item>

                    <flux:menu.item class="gap-3 pointer-events-none">
                        <flux:icon.clock class="w-5 h-5"/>
                        {{ $template->start_time->format('H:i') }} – {{ $template->end_time->format('H:i') }}
                    </flux:menu.item>
                </flux:menu.group>
                <flux:menu.group>
                    <flux:menu.item class="gap-3 pointer-events-none">
                        <flux:icon.calendar class="w-5 h-5"/>
                        <div class="flex flex-col">
                            <flux:text size="md" class="">{{ __('Repeats on') }}</flux:text>
                            <flux:text size="md">
                                {{ $template->days_of_week_formatted }}
                            </flux:text>
                        </div>
                    </flux:menu.item>
                    <flux:menu.item class="gap-3 pointer-events-none">
                        <flux:icon.information-circle class="w-5 h-5"/>
                        <div class="flex flex-col">
                            <flux:text size="md" class="">{{ __('Reservation type') }}</flux:text>
                            <flux:text size="md">
                                {{ __('reservation_'.$template->type->value) }}
                            </flux:text>
                        </div>
                    </flux:menu.item>

                    @foreach(($template->expansion?->extensionAttributes ?? []) as $key => $value)
                        <flux:menu.item class="gap-3 pointer-events-none">
                            <flux:icon.information-circle class="w-5 h-5"/>
                            <div class="flex flex-col">
                                <flux:text size="md" class="">{{ __(ucfirst(str_replace('_', ' ', $key))) }}</flux:text>
                                <flux:text size="md">{{ $value }}</flux:text>
                            </div>
                        </flux:menu.item>
                    @endforeach

                </flux:menu.group>
            </flux:menu>
        </flux:dropdown>
        @endscope
    </x-mary-table>
</div>
