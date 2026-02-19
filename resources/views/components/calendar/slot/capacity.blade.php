<button class="flex w-full bg-emerald-200/50 dark:bg-emerald-950/50 overflow-hidden cursor-pointer"
        @mousedown . stop
        style="height: calc(var(--spacing)*14*{{$reservation->duration_minutes}}/60 - 1px);">
    <div class="px-2 w-full">
        <flux:heading class="text-[12px] leading-[14px] md:leading-4">
            {{$reservation->start_time->format('H:i')}}
            <span class="hidden md:inline">-</span>
            {{$reservation->end_time->format('H:i')}}
        </flux:heading>
        <flux:text class="">
            {{$reservation->capacity->title}}
        </flux:text>
        <flux:text class="">
            {{$reservation->attendees_count}}
            /
            {{$reservation->capacity->max_people}}

        </flux:text>
    </div>
</button>
