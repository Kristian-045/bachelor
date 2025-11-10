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
        <flux:menu class="min-w-[200px] p-4 space-y-2">
            <div class="border-b border-zinc-300 dark:border-zinc-800 pb-2">
                <div class="flex items-center gap-2">
                    <flux:icon.user class="w-5 h-5 text-primary-500"/>
                    <div>
                        <flux:heading size="md" class="font-semibold leading-tight">
                            {{ $reservation->reserver->name }}
                        </flux:heading>
                        <flux:text size="sm" class="text-zinc-500 mt-0.5">
                            {{ $reservation->reserver_type_name }}
                        </flux:text>
                    </div>
                </div>

            </div>

            <div class="space-y-2 text-sm">
                <div class="flex items-center gap-2">
                    <flux:icon.map-pin class="w-5 h-5 text-primary-500"/>
                    <span>{{ $reservation->sportField->name }}</span>
                </div>

                <div class="flex items-center gap-2">
                    <flux:icon.calendar class="w-5 h-5 text-primary-500"/>
                    <span>{{ $reservation->start_time->format('j. n. Y') }}</span>
                </div>

                <div class="flex items-center gap-2">
                    <flux:icon.clock class="w-5 h-5 text-primary-500"/>
                    <span>
                    {{ $reservation->start_time->format('H:i') }} – {{ $reservation->end_time->format('H:i') }}
                </span>
                </div>
            </div>

{{--           todo add translations--}}
            <div class="pt-3 border-t border-zinc-300 dark:border-zinc-700 grid grid-cols-2 gap-2">
                <flux:button size="sm" >{{ __('Edit') }}</flux:button>
                <flux:button size="sm" variant="danger">{{ __('Delete') }}</flux:button>
            </div>
        </flux:menu>
    </flux:dropdown>
</div>
