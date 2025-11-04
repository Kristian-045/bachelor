<?php

use App\Models\GroupUser;
use App\Models\Reservation;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Volt\Component;

new class extends Component {

    public string|null $reserver_type;
    public int|null $reserver_id;
    public int|null $facility_id;
    public Carbon $selected_date;

    public Carbon $start_date;
    public Carbon $end_date;

    public int $start_time_hour;
    public int $end_time_hour;

    public array $week_reservations = [];
    public array $time_hours = [];


    public function mount($reserver_type = null, $reserver_id = null): void
    {
        $this->reserver_type = $reserver_type;
        $this->reserver_id = $reserver_id;

        $this->setSelectedDate();
        $this->setTimeHours();
        $this->loadWeekReservations();
    }

    #[NoReturn]
    private function loadWeekReservations(): void
    {
        $reservations = $this->getReservations();

        $date = $this->start_date->copy();
        for ($i = 0; $i < 7; $i++) {
            $formated_date = $date->format('j.n');

            $this->week_reservations[$formated_date] = [
                'date' => $formated_date,
                'day_name' => $date->isoFormat('ddd'),
                'active' => $date->equalTo(Carbon::today()),
                'reservations' => $reservations[$formated_date] ?? []
            ];
            $date->addDay();
        }
    }

    private function getReservations(): Collection
    {
        $reservations = Reservation::where('reserver_type', $this->reserver_type)
            ->where('reserver_id', $this->reserver_id)
            ->whereBetween('start_time', [$this->start_date, $this->end_date])
            ->get()
            ->map(function ($r) {
                $r->time_slot_minutes = $r->start_time->hour * 60 + $r->start_time->minute - $this->start_time_hour * 60;
                $r->duration_minutes = $r->start_time->diffInMinutes($r->end_time);
                return $r;
            })
            ->groupBy(fn($r) => Carbon::parse($r->start_time)->format('j.n'));
        return $reservations;
    }

    private function setSelectedDate(): void
    {
        $string_date = request()->query('date');
        if ($string_date) {
            $this->selected_date = Carbon::parse($string_date);
        } else {
            $this->selected_date = Carbon::today();
        }
        $this->start_date = $this->selected_date->copy()->startOfWeek(CarbonInterface::MONDAY);
        $this->end_date = $this->start_date->copy()->addDays(7);
    }

    private function setTimeHours(): void
    {
        $times = [];
        $this->start_time_hour = config('reservation.start_time_hour');
        $this->end_time_hour = config('reservation.end_time_hour');
        for ($i = $this->start_time_hour; $i <= $this->end_time_hour; $i++) {
            $times[] = $i;
        }
        $this->time_hours = $times;
    }

};
?>

<div class="flex gap-2">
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
            <div @class([ 'grid grid-cols-1 relative',
                'bg-base-200'=>$day_reservations['active']]
                )>
                <div @class(["text-center pb-2 border-b border-b-zinc-400
                            sticky lg:top-0 top-16 bg-base-100 z-2",
                            'bg-base-200'=>$day_reservations['active']
                            ]
                )>
                    <flux:text size="xl">{{__('calendar.'.$day_reservations['day_name'])}}</flux:text>
                    <flux:text size="lg">{{__($day_reservations['date'])}}</flux:text>
                </div>
                @for ($i = 0; $i < count($time_hours)-1; $i++)
                    <div class="h-14 border-b border-dashed border-zinc-400
                    grid grid-cols-1 divide-y divide-dashed divide-zinc-200 dark:divide-zinc-600 ">
                        <div></div>
                        <div></div>
                    </div>
                @endfor

                {{-- blocks of reservations --}}
                @foreach($day_reservations['reservations'] as $reservation)
                    <div class="test absolute w-full pt-15 mt-[1px] ">
                        <div class="w-full bg-primary-500 ]"
                             style="margin-top: calc(var(--spacing)*14*{{$reservation->time_slot_minutes}}/60);
                            height: calc(var(--spacing)*14*{{$reservation->duration_minutes}}/60 - 1px); ">
                            <div class="px-2 bg-zinc-800/15 dark:bg-zinc-800/25 shadow-md">
                                <flux:text class="text-center text-white text-[12px] leading-[14px] md:leading-5">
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
