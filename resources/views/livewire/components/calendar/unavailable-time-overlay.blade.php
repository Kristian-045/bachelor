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

    public ?int $day_index;

    public function mount($sport_field, $day_name): void
    {
        if ($sport_field === null) return;

        $this->day_index = DayOfWeekEnum::fromShortLabel($day_name)->value;
        $hour_slot_height = config('reservation.hour_slot_height');
        $top_bar_offset = config('reservation.calendar_top_bar_offset');
        $calendar_start_time = config('reservation.start_time_hour');
        $calendar_end_time = config('reservation.end_time_hour');

        if ($sport_field->opening_hours[$this->day_index]['closed']) {
            $opening_hour = $calendar_end_time;
            $close_hour = $calendar_end_time;
        } else {
            $open = Carbon::parse($sport_field->opening_hours[$this->day_index]['open']);
            $opening_hour = $open->hour + ($open->minute / 60);

            $close = Carbon::parse($sport_field->opening_hours[$this->day_index]['close']);
            $close_hour = $close->hour + ($close->minute / 60);
        }

        $this->start_time_pixels = max(0, $opening_hour - $calendar_start_time) * $hour_slot_height + $top_bar_offset;
        $this->end_time_pixels = max(0, $calendar_end_time - $close_hour) * $hour_slot_height;

    }

}
?>
<div class="contents time-unavailability">
    @isset($sport_field)
        <div class="absolute inset-0" style="height: {{$start_time_pixels}}px">
            <x-placeholder-pattern
                class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/40 bg-zinc-400/20"/>
        </div>
        <div class="absolute bottom-0 w-full" style="height: {{$end_time_pixels}}px">
            <x-placeholder-pattern
                class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/40 bg-zinc-400/20"/>
        </div>
    @endisset
</div>
