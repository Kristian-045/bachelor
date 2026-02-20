<?php

use App\Models\CapacityReservation;
use App\Models\ReservationAttendee;
use App\Services\CapacityReservationService;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new class extends Component {

    use WithPagination, Toast;

    public CapacityReservation $reservation;

    public array $headers = [];
    public array $sortBy = ['column' => 'user_name', 'direction' => 'asc'];

    public function mount(CapacityReservation $reservation): void
    {
        $this->reservation = $reservation;

        $this->headers = [
            ['key' => 'user_name', 'label' => __('User')],
            ['key' => 'created_at', 'label' => __('Joined at')],
        ];
    }

    public function with(): array
    {
        return [
            'query' => ReservationAttendee::query()
                ->where('capacity_reservation_id', $this->reservation->id)
                ->withAggregate('user', 'name')
                ->orderBy(...array_values($this->sortBy))
                ->paginate(
                    perPage: 7,
                    pageName: 'attendees-page'
                )
        ];
    }

    #[On('remove-attendee')]
    public function remove(ReservationAttendee $attendee): void
    {
        $result = CapacityReservationService::cancelAttendance($attendee);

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
        @can('manageAttendees', $this->reservation)
            <livewire:components.universal.confirm-action
                event="remove-attendee"
                :payload="['attendee'=>$attendee]"
                :title="__('Delete attendee')"
                :text="__('Do you really want to remove this attendee?')"
                :button-label="__('Remove')"
                buttonClass="btn-error btn-soft sm:text-nowrap"
                icon="o-trash"
            />
        @endcan
        @endscope

    </x-mary-table>
</div>
