<button class="flex w-full h-full overflow-hidden cursor-pointer"
        @mousedown.stop>
    <div class="w-full h-full">
        <flux:heading class="px-2">{{$reservation->unavailability?->reason}}</flux:heading>
        <x-placeholder-pattern
            class="absolute inset-0 size-full stroke-gray-900/30 dark:stroke-neutral-100/30 bg-red-400/20"
            style="height: calc(var(--spacing)*14*{{$reservation->duration_minutes}}/60 - 1px);"
        />
    </div>
</button>
