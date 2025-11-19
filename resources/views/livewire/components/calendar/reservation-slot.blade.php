<?php

use App\Models\GroupUser;
use App\Models\Reservation;
use App\Queries\ReservationQuery;
use App\Services\CalendarService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;

new class extends Component {

    public ?Reservation $reservation;

    public function mount($reservation = null): void
    {
    }
};
?>

<div class="reservation-slot absolute w-full mt-[1px] "
     style="top: calc((var(--spacing)*14*{{$reservation->time_slot_minutes}}/60) + var(--spacing)*15);
            left: calc({{ $reservation->column_index }} * (100% / {{ $reservation->column_count }}));
            width: calc(100% / {{ $reservation->column_count }});"
>
    <flux:dropdown position="left" align="center">

        <button class="flex w-full bg-sky-200/50 dark:bg-sky-950/50 overflow-hidden"
                @mousedown.stop
                style="height: calc(var(--spacing)*14*{{$reservation->duration_minutes}}/60 - 1px);">
            <div class="px-2 w-full">
                <flux:heading class="text-[12px] leading-[14px] md:leading-4">
                    {{$reservation->start_time->format('H:i')}}
                    <span class="hidden md:inline">-</span>
                    {{$reservation->end_time->format('H:i')}}
                </flux:heading>
                <flux:text class="">
                    {{$reservation->reserver->name}}
                </flux:text>
                <flux:text class="">
                    {{$reservation->sportField->name}}
                </flux:text>
            </div>
        </button>
        <livewire:components.calendar.slot-popup :reservation="$reservation"/>
    </flux:dropdown>
</div>
