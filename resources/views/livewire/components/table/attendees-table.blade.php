<?php

use App\Models\CapacityReservation;
use App\Models\ReservationAttendee;
use App\Queries\ReservationAttendeeQuery;
use App\Services\CapacityReservationService;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new class extends Component {

    use WithPagination, Toast;

    public array $filter = [];
    public array $headers = [];
    public array $sortBy = ['column' => 'user_name', 'direction' => 'asc'];

    public function mount(array $filter): void
    {

        $this->headers = [
            ['key' => 'user_name', 'label' => __('User')],
            ['key' => 'created_at', 'label' => __('Joined at')],
        ];
    }

    public function with(): array
    {
        return [
            'query' => (new ReservationAttendeeQuery())
                ->query($this->filter)
                ->withAggregate('user', 'name')
                ->orderBy(...array_values($this->sortBy))
                ->with(['capacityReservation.reservation', 'capacityReservation.reservationTemplate'])
                ->paginate(
                    perPage: 7,
                    pageName: 'attendees-page'
                )
        ];
    }

    #[On('attendees-refresh')]
    public function refresh()
    {
    }

    #[On('remove-attendee')]
    public function remove(ReservationAttendee $attendee): void
    {
        $service = app(CapacityReservationService::class);
        $result = $service->cancelAttendance($attendee);

        $this->toast(...$result->toToast());
    }
};
?>

<div>
    <x-mary-table
        :headers="$headers"
        :sort-by="$sortBy"
        :rows="$query"
        show-empty-text
        :empty-text="__('No attendees found').'.'"
        with-pagination>

        @scope('cell_user_name', $attendee)
        <flux:link :href="route('user.view',$attendee->user_id)">
            {{ $attendee->user_name }}
        </flux:link>
        @endscope

        @scope('cell_created_at', $attendee)
        {{ $attendee->created_at?->format('d.m.Y H:i') }}
        @endscope

        @scope('actions', $attendee)
        @can('removeAttend', [CapacityReservation::class, $attendee, $attendee->parentReservation])
            <livewire:components.universal.confirm-action
                :key="'attendance-delete-'.$attendee->id"
                event="remove-attendee"
                :payload="['attendee' => $attendee]"
                :title="__('Delete attendee')"
                :text="__('Do you really want to remove this attendee?')"
                button-label=""
                buttonClass="btn-error btn-soft sm:text-nowrap"
                icon="o-trash"
            />
        @endcan
        @endscope

    </x-mary-table>
</div>
