<?php

use App\Models\GroupUser;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Livewire\Volt\Component;

new class extends Component {


    public array $calendar_days = [];
    public array $time_hours = [];

    public function mount(GroupUser $groupUser): void
    {
        $this->calendar_days = $this->getCurrentWeekDays();
//        dd($this->getTimeHours());
        $this->time_hours = $this->getTimeHours();
    }

    private function getTimeHours(): array
    {
        $times = [];
        $startTime = config('reservation.start_time_hour');
        $endTime = config('reservation.end_time_hour');
        for ($i = $startTime; $i <= $endTime; $i++) {
            $times[] = $i;
        }
        return $times;
    }

    private function getCurrentWeekDays(): array
    {
        $startOfWeek = Carbon::now()->startOfWeek(CarbonInterface::MONDAY);
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $days[] = [
                'day_name' => $date->isoFormat('ddd'),
                'date' => $date->format('j.n.'),
            ];
        }
        return $days;
    }

};
?>

<div class="flex gap-2">
    <div class="w-12 relative">
        <div class="pt-12 absolute">
            @foreach($time_hours as $hours)
                <div class="h-15">
                    <p class="text-right">{{$hours}}:00</p>
                </div>
            @endforeach
        </div>
    </div>
    <div class="flex-1 grid grid-cols-7 mb-4
    divide-x divide-zinc-400
    border-x border-zinc-400">
        @foreach($calendar_days as $day)
            <div class="grid grid-cols-1 ">
                <div class="text-center pb-2 border-b border-b-zinc-400 border-dashed ">
                    <flux:text size="xl">{{__($day['day_name'])}}</flux:text>
                    <flux:text size="lg">{{__($day['date'])}}</flux:text>
                </div>
                @for ($i = 0; $i < count($time_hours)-1; $i++)
                    <div class="h-15 border-b border-dashed border-zinc-400
                    grid grid-cols-1 divide-y divide-dashed divide-zinc-200 dark:divide-zinc-600 "
                    >
                        <div></div>
                        <div></div>
                    </div>
                @endfor
            </div>
        @endforeach
    </div>
</div>
