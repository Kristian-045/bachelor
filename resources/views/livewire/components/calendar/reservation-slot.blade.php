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
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public int $hourSlotHeight;

    public Reservation $reservation;

    public function mount($reservation = null): void
    {
        $this->hourSlotHeight = config('reservation.hour_slot_height');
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
    }

    public function delete(): void
    {
        $service = app(ReservationService::class);
        $result = $service->destroy($this->reservation);
        $this->toast(...$result->toToast());
        $this->dispatch('calendar-refresh');
        $this->skipRender();
    }
};
?>

<div class="reservation-slot absolute w-full mt-[1px] "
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
