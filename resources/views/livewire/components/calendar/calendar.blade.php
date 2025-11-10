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
use Livewire\Attributes\Url;
use Livewire\Volt\Component;

new class extends Component {
    public array $time_hours = [];
    public int $start_time_hour;

    public array $auth_reservation = [];
    public ?string $reserver_type = null;
    public ?int $reserver_id = null;
    public ?int $sport_field_id = null;

    public bool $open_create_reservation = false;

    #[Url]
    public string $date = '';

    #[On('calendar-refresh')]
    public function refresh($date = null): void
    {
        $this->date = $date;
    }

    public function mount($reserver_type = null, $reserver_id = null, $sport_field_id = null): void
    {
        $this->auth_reservation = [Reservation::class, ['reserver_id' => $reserver_id, 'reserver_type' => $reserver_type]];
        $this->reserver_type = $reserver_type;
        $this->reserver_id = $reserver_id;
        $this->sport_field_id = $sport_field_id;
        $this->setTimeHours();
    }

    public function with(): array
    {
        $calendar = new CalendarService(
            reserver_type: $this->reserver_type,
            reserver_id: $this->reserver_id,
            sport_field_id: $this->sport_field_id,
            selected_date: $this->getSelectedDate()
        );

        return [
            'week_reservations' => $calendar->getWeekReservations()
        ];
    }

    private function getSelectedDate(): Carbon
    {
        if ($this->date && strtotime($this->date) !== false) {
            return Carbon::parse($this->date);
        }
        return Carbon::today();
    }

    private function setTimeHours(): void
    {
        $times = [];
        $this->start_time_hour = config('reservation.start_time_hour');
        $this->end_time_hour = config('reservation.end_time_hour');

        $this->time_hours = range(
            $this->start_time_hour,
            $this->end_time_hour
        );
    }

    #[On('create-reservation')]
    public function handleReservation(): void
    {
        $this->open_create_reservation = true;
    }
};
?>

<div class="flex gap-2">
    @can('showCreate',$auth_reservation)
        <x-mary-modal wire:model="open_create_reservation" without-trap-focus
                      box-class="md:w-[1000px] max-w-200!">
            {{--        todo add reserver id and type of group to form--}}
            <livewire:reservation.form :reservation="['reserver_id'=>$reserver_id,'reserver_type'=>$reserver_type]"/>
        </x-mary-modal>
    @endcan
    <div class="w-8 md:w-10 relative">
        <div class="pt-[50px] md:pt-12 absolute">
            @foreach($time_hours as $hours)
                <div class="h-14">
                    <flux:text class="text-right md:text-[14px] text-[12px]">{{$hours}}:00</flux:text>
                </div>
            @endforeach
        </div>
    </div>
    {{--    grid --}}
    <div class="flex-1 grid grid-cols-7 mb-4 relative
    divide-x divide-zinc-400
    border-x border-zinc-400">
        @foreach($week_reservations as $day_reservations)
            <div :key="'{{ $day_reservations['date'] }}'"
                @class([ 'grid grid-cols-1 relative',
                'bg-base-200'=>$day_reservations['active']]
                )>
                {{-- header of calendar --}}
                <div @class(["text-center pb-2 border-b border-b-zinc-400
                            sticky lg:top-0 top-16 bg-base-100 z-2",
                            'bg-base-200'=>$day_reservations['active']
                            ]
                )>
                    <flux:text size="xl">{{__('calendar.'.$day_reservations['day_name'])}}</flux:text>
                    <flux:text size="lg">{{__($day_reservations['date'])}}</flux:text>
                </div>

                {{-- hour grid --}}
                @for ($i = 0; $i < count($time_hours)-1; $i++)
                    <div :key="'{{ $day_reservations['date'] . $i }}'"
                         class="h-14 border-b border-dashed border-zinc-400
                    grid grid-cols-1 divide-y divide-dashed divide-zinc-200 dark:divide-zinc-600 ">
                        <div></div>
                        <div></div>
                    </div>
                @endfor

                {{-- Draggable Slot Component --}}
                @can('showCreate',$auth_reservation)
                    <livewire:components.calendar.drag-slot
                        :key="'drag-'.$day_reservations['date']"
                        :date="$day_reservations['full_date']"
                        :start_time="$start_time_hour"
                    />
                @endcan

                {{-- Existing reservations --}}
                @foreach($day_reservations['reservations'] as $reservation)
                    <div class="reservation-slot absolute w-full mt-[1px] " style="
                        top: calc((var(--spacing)*14*{{$reservation->time_slot_minutes}}/60) + var(--spacing)*15);
                        left: calc({{ $reservation->column_index }} * (100% / {{ $reservation->column_count }}));
                        width: calc(100% / {{ $reservation->column_count }});"
                    >
                        <div class="w-full bg-primary-500  overflow-hidden"
                             @mousedown.stop
                             style="height: calc(var(--spacing)*14*{{$reservation->duration_minutes}}/60 - 1px);">
                            <div class="px-2 bg-zinc-800/15 dark:bg-zinc-800/25 shadow-md">
                                <flux:text class="text-center text-white text-[12px] leading-[14px] md:leading-4">
                                    {{$reservation->start_time->format('H:i')}}
                                    <span class="hidden md:inline">-</span>
                                    {{$reservation->end_time->format('H:i')}}
                                </flux:text>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
