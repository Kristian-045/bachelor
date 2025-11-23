<?php

use App\Data\DayOfWeekEnum;
use App\Models\SportField;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;

new class extends Component {
    public ?SportField $sport_field;
    public int $start_time_pixels;
    public int $end_time_pixels;
    public array $unavailabilities;

    public ?int $day_index;

    public function mount($sport_field, $day_name, array $unavailabilities): void
    {
        if ($sport_field === null) return;

        $this->day_index = DayOfWeekEnum::fromShortLabel($day_name)->value;
        $hour_slot_heigh = config('reservation.hour_slot_heigh');
        $top_bar_offset = config('reservation.calendar_top_bar_offset');
        $calendar_start_time = config('reservation.start_time_hour');
        $calendar_end_time = config('reservation.end_time_hour');

        $opening_hour = Carbon::parse($sport_field->opening_hours[$this->day_index]['open'])
                ->secondsSinceMidnight() / 3600;

        $close_hour = Carbon::parse($sport_field->opening_hours[$this->day_index]['close'])
                ->secondsSinceMidnight() / 3600;

        $this->start_time_pixels = max(0, $opening_hour - $calendar_start_time) * $hour_slot_heigh + $top_bar_offset;
        $this->end_time_pixels = max(0, $calendar_end_time - $close_hour) * $hour_slot_heigh;

        // unavailabilities
        $this->unavailabilities = $unavailabilities;
        foreach ($this->unavailabilities as $index => $unavailability) {
            $start_time_in_hour = max(Carbon::parse($unavailability['start'])->secondsSinceMidnight() / 3600, $opening_hour);
            $end_time_in_hour = min(Carbon::parse($unavailability['end'])->secondsSinceMidnight() / 3600, $close_hour);

            $this->unavailabilities[$index]['top'] = ($start_time_in_hour - $calendar_start_time) * $hour_slot_heigh + $top_bar_offset + 1;
            $this->unavailabilities[$index]['height'] = ($end_time_in_hour - $start_time_in_hour) * $hour_slot_heigh - 1;
        }
    }

}
?>
<div class="contents time-unavailability">
    @isset($sport_field)
        <div class="absolute inset-0" style="height: {{$start_time_pixels}}px">
            <x-placeholder-pattern
                class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 bg-zinc-400/20"/>
        </div>
        <div class="absolute bottom-0 w-full" style="height: {{$end_time_pixels}}px">
            <x-placeholder-pattern
                class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 bg-zinc-400/20"/>
        </div>
        @foreach($unavailabilities as $unavailability)
            <div class="absolute w-full left-0"
                 style="top:{{$unavailability['top']}}px;
                 height: {{$unavailability['height']}}px">
                <livewire:components.calendar.unavailability-slot
                    key="unavailability-slot-id-{{$unavailability['data']->id}}"
                    :unavailability="$unavailability['data']" />
            </div>
        @endforeach
    @endisset
</div>
