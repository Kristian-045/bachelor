<?php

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

    public ?Reservation $reservation;

    public function mount($reservation = null): void
    {
    }

    public function delete(): void
    {
        $result = ReservationService::delete($this->reservation);
        $this->toast(...$result->toToast());
        $this->dispatch('calendar-refresh');
    }
};
?>

<div class="reservation-slot absolute w-full mt-[1px] "
     style="top: calc((var(--spacing)*14*{{$reservation->time_slot_minutes}}/60) + var(--spacing)*15);
            left: calc({{ $reservation->column_index }} * (100% / {{ $reservation->column_count }}));
            width: calc(100% / {{ $reservation->column_count }});"
>
    <flux:dropdown position="left" align="center">
        <button class="flex w-full bg-sky-200/50 dark:bg-sky-950/50 overflow-hidden cursor-pointer"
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

        <flux:menu class="min-w-[230px] max-w-[270px]">
            <flux:menu.group>
                <flux:menu.item :href="$reservation->reserver_link"
                    @class(['pointer-events-none'=> method_exists($reservation->reserver, 'trashed') && $reservation->reserver->trashed()])>
                    <div class="flex items-center gap-3 ">
                        <flux:icon.user class="w-5 h-5"/>
                        <div>
                            <div class="flex flex-wrap gap-2">
                                <flux:heading size="md" class="font-semibold leading-tight">
                                    {{ $reservation->reserver->name }}
                                </flux:heading>
                                @if(method_exists($reservation->reserver, 'trashed') && $reservation->reserver->trashed())
                                    <flux:text>({{__('deleted')}})</flux:text>
                                @endif
                            </div>

                            <flux:text size="sm" class=" mt-0.5">
                                {{ __($reservation->reserver_type_name )}}
                            </flux:text>
                        </div>
                    </div>
                </flux:menu.item>
            </flux:menu.group>

            <flux:menu.group>
                <flux:menu.item class="gap-3" :href="route('sport-field.view',$reservation->sportField)">
                    <flux:icon.map-pin class="w-5 h-5"/>
                    {{ $reservation->sportField->name }}
                </flux:menu.item>

                <flux:menu.item class="gap-3 pointer-events-none">
                    <flux:icon.calendar class="w-5 h-5"/>
                    {{ $reservation->start_time->format('j. n. Y') }}
                </flux:menu.item>

                <flux:menu.item class="gap-3 pointer-events-none">
                    <flux:icon.clock class="w-5 h-5"/>
                    {{ $reservation->start_time->format('H:i') }} – {{ $reservation->end_time->format('H:i') }}
                </flux:menu.item>
            </flux:menu.group>

            @canany(['edit', 'delete'], $reservation)
                <flux:menu.group>
                    @can('edit', $reservation)
                        <flux:menu.item class="gap-3"
                                        :href="route('reservation.edit',$reservation).'?return=' . urlencode(request()->path() . (request()->getQueryString() ? '?' . request()->getQueryString() : ''))">
                            <flux:icon.pencil-square class="w-4 h-4"/>
                            {{ __('Edit') }}
                        </flux:menu.item>
                    @endcan

                    @can('delete', $reservation)
                        <flux:menu.item class="gap-3 cursor-pointer" variant="danger"
                                        wire:click="delete()">
                            <flux:icon.trash class="w-4 h-4"/>
                            {{ __('Delete') }}
                        </flux:menu.item>
                    @endcan
                </flux:menu.group>
            @endcanany
        </flux:menu>

    </flux:dropdown>
</div>
