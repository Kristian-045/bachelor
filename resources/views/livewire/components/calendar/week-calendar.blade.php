<?php

use App\Models\GroupUser;
use App\Models\Reservation;
use App\Models\SportField;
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
    public int $end_time_hour;

    public ?array $base_reservers = [];
    public ?array $base_sport_fields = [];

    public ?array $reservers = [];
    public ?array $sport_fields = [];

    #[Url]
    public string $date = '';
    public int $refresh = 0;

    #[On('close-create-reservation')]
    #[On('calendar-refresh')]
    public function refresh($date = null): void
    {
        if ($date !== null) {
            $this->date = $date;
        }
        $this->refresh++;
    }

    public function mount($sport_fields = null, $reservers = null): void
    {
        $this->base_reservers = $reservers;
        $this->base_sport_fields = $sport_fields;

        // Initialize reservers from URL if not locked (more than 1 base reserver)
        $urlReservers = $this->parseReserversFromUrl();
        if ($urlReservers && count($this->base_reservers ?? []) !== 1) {
            $this->reservers = $urlReservers;
        } else {
            $this->reservers = $this->base_reservers;
        }

        // Initialize sport fields from URL if not locked (exactly 1 base field)
        $urlSportFields = $this->parseSportFieldsFromUrl();
        if ($urlSportFields && count($this->base_sport_fields ?? []) !== 1) {
            $this->sport_fields = $urlSportFields;
        } else {
            $this->sport_fields = $this->base_sport_fields;
        }

        $this->setTimeHours();
    }

    private function parseReserversFromUrl(): ?array
    {
        $urlValue = request()->query('reservers');
        if (!$urlValue) return null;

        $items = is_array($urlValue) ? $urlValue : explode(',', $urlValue);
        $reservers = [];

        foreach ($items as $item) {
            if (is_string($item) && str_contains($item, ':')) {
                [$type, $id] = explode(':', $item);
                $reservers[] = [
                    'reserver_id' => $id,
                    'reserver_type' => str_contains($type, '\\') ? $type : "App\\Models\\$type"
                ];
            }
        }

        return !empty($reservers) ? $reservers : null;
    }

    private function parseSportFieldsFromUrl(): ?array
    {
        $urlValue = request()->query('sport_fields');
        if (!$urlValue) return null;

        $items = is_array($urlValue) ? $urlValue : explode(',', $urlValue);
        return array_map('intval', array_filter($items));
    }

    public function with(): array
    {
        $sport_field = null;
        if (count($this->sport_fields) === 1) {
            $sport_field = SportField::findOrFail($this->sport_fields[0]);
        }
        $calendar = new CalendarService(
            reservers: $this->reservers,
            sport_fields: $this->sport_fields,
            selected_date: $this->getSelectedDate()
        );

        return [
            'week_reservations' => $calendar->getWeekReservations(),
            'sport_field' => $sport_field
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

    #[On('filter-updated')]
    public function updateFilters(array $reservers, ?array $sport_fields = null): void
    {
        if (empty($reservers)) {
            $reservers = $this->base_reservers;
        }
        if (empty($sport_fields)) {
            $sport_fields = $this->base_sport_fields;
        }
        $this->reservers = $reservers;
        $this->sport_fields = $sport_fields;
    }

    #[On('update-calendar-filters')]
    public function updateFilter(string $name, mixed $value): void
    {
        if ($name === 'reservers') {
            $reservers = [];
            foreach ((array)$value as $item) {
                if (is_string($item) && str_contains($item, ':')) {
                    [$type, $id] = explode(':', $item);
                    $reservers[] = [
                        'reserver_id' => $id,
                        'reserver_type' => str_contains($type, '\\') ? $type : "App\\Models\\$type"
                    ];
                }
            }
            $this->reservers = !empty($reservers) ? $reservers : $this->base_reservers;
        }

        if ($name === 'sport_fields') {
            $this->sport_fields = !empty($value) ? (array)$value : $this->base_sport_fields;
        }
    }

    public function placeholder(array $params = [])
    {
        return view('components.skeleton.calendar', $params);
    }
};
?>

<div class="flex gap-2">

    <!-- TIME COLUMN -->
    <div class="w-8 md:w-10 relative shrink-0">
        <div class="pt-[59px] md:pt-14 absolute w-full">
            @foreach($time_hours as $hours)
                <div class="h-14">
                    <flux:text class="text-right md:text-[14px] text-[12px]">
                        {{ $hours }}:00
                    </flux:text>
                </div>
            @endforeach
        </div>
    </div>

    <!-- CALENDAR -->
    <div
        data-test="calendar"
        x-data="{ scrollX: 0 }"
        class="flex-1 flex flex-col border-x border-zinc-400"
    >

        <!--  STICKY HEADER (OUTSIDE SCROLL) -->
        <div
            class="sticky top-16 lg:top-0 z-3 bg-base-100 border-b border-zinc-400
           overflow-x-auto scrollbar-none"
            x-ref="headerWrapper"
        >
            <div class="grid grid-cols-7 w-[350%] md:w-[233.33%] lg:w-auto divide-x divide-zinc-400">
                @foreach($week_reservations as $day)
                    <div
                        @class([
                            'text-center py-2',
                            'bg-base-200' => $day['active']
                        ])
                    >
                        <flux:text size="xl">
                            {{ __('calendar.' . $day['day_name']) }}
                        </flux:text>

                        <flux:text size="lg">
                            {{ __($day['date']) }}
                        </flux:text>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- SCROLLABLE BODY -->
        <div
            class="overflow-x-auto snap-x snap-mandatory scroll-smooth"
            @scroll="$refs.headerWrapper.scrollLeft = $event.target.scrollLeft"
        >
            <div class="grid grid-cols-7 w-[350%] md:w-[233.33%] lg:w-auto
                        divide-x divide-zinc-400">

                @foreach($week_reservations as $day_reservations)

                    <div
                        :key="'{{ $day_reservations['date'] }}'"
                        @class([
                            'relative snap-start',
                            'bg-base-200/50' => $day_reservations['active']
                        ])
                    >

                        <!-- HOUR GRID -->
                        @for ($i = 0; $i < count($time_hours)-1; $i++)
                            <div
                                :key="'{{ $day_reservations['date'] . $i }}'"
                                class="h-14 border-b border-dashed border-zinc-400
                                       grid grid-cols-1 divide-y divide-dashed
                                       divide-zinc-200 dark:divide-zinc-600"
                            >
                                <div></div>
                                <div></div>
                            </div>
                        @endfor

                        <!-- DRAG SLOT -->
                        @can('create',  [Reservation::class, count($reservers)==1 ? $reservers[0] : [] ])
                            <livewire:components.calendar.drag-slot
                                :key="'drag-'.$day_reservations['date']"
                                :date="$day_reservations['full_date']"
                                :start_time="$start_time_hour"
                                :end_time="$end_time_hour"
                            />
                        @endcan

                        <!-- UNAVAILABLE -->
                        <livewire:components.calendar.unavailable-time-overlay
                            :key="'calendar-unavailability'.$day_reservations['day_name'].implode('',$sport_fields).$refresh"
                            :sport_field="$sport_field"
                            :day_name="$day_reservations['day_name']"
                        />

                        <!-- RESERVATIONS -->
                        @foreach($day_reservations['reservations'] as $reservation)
                            <livewire:components.calendar.reservation-slot
                                :key="'reservation-'.$reservation->id.'-'.$reservation->column_index.'-'.$reservation->column_count"
                                :reservation="$reservation"
                            />
                        @endforeach

                    </div>

                @endforeach

            </div>
        </div>

    </div>
</div>

