<button class="flex w-full bg-sky-200/50 dark:bg-sky-950/50 overflow-hidden cursor-pointer"
        @mousedown . stop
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
