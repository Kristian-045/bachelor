<?php

use App\Data\ReservationType;
use App\Models\GroupUser;
use App\Models\Reservation;
use App\Queries\ReservationQuery;
use App\Services\CalendarService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;

new class extends Component {


    public int $hourSlotHeight;

    public Reservation $reservation;
    public int $column_index = 0;
    public int $column_count = 1;

    public function mount(Reservation $reservation): void
    {
        $this->hourSlotHeight = config('reservation.hour_slot_height');
        $this->column_index = $reservation->column_index ?? 0;
        $this->column_count = $reservation->column_count ?? 1;
    }

    #[On('reservation-slot-refresh-{reservation.id}')]
    public function refresh(): void
    {
        $this->reservation = Reservation::withCount('attendees')
            ->with([
                'sportField',
                'reserver',
                'capacity',
                'unavailability',
            ])->findOrFail($this->reservation->id);

        $this->reservation->column_index = $this->column_index;
        $this->reservation->column_count = $this->column_count;
    }

    public function delete(): void
    {
        $service = app(ReservationService::class);
        $result = $service->destroy($this->reservation);
        $result->dispatch();
        $this->dispatch('calendar-refresh');
        $this->skipRender();
    }
};
?>

<div class="reservation-slot absolute w-full "
     data-test="reservation-slot-{{ $reservation->id }}"
     style="top: calc({{$hourSlotHeight}}px*{{$reservation->time_slot_minutes}}/60 );
            left: calc({{ $reservation->column_index }} * (100% / {{ $reservation->column_count }}));
            width: calc(100% / {{ $reservation->column_count }});"
>
    <flux:dropdown x-data="{ position: window.innerWidth < 640 ? 'bottom' : 'left' }" ::position="position" align="center">
        @if($reservation['type'] === ReservationType::Normal)
            <x-calendar.slot.normal :reservation="$reservation"/>
            <x-calendar.slot.tab.normal :reservation="$reservation"/>
        @elseif($reservation['type'] === ReservationType::Capacity)
            <x-calendar.slot.capacity :reservation="$reservation"/>
            <x-calendar.slot.tab.capacity :reservation="$reservation"/>
        @elseif($reservation['type'] === ReservationType::Unavailability)
            <x-calendar.slot.unavailability :reservation="$reservation"/>
            <x-calendar.slot.tab.unavailability :reservation="$reservation"/>
        @endif
    </flux:dropdown>
</div>
