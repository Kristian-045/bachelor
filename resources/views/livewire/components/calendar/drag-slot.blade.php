<?php

use Carbon\Carbon;
use Livewire\Volt\Component;

new class extends Component {

    public int $start_time = 0;
    public int $end_time = 0;
    public Carbon $date;

    public function mount($start_time, $end_time, $date): void
    {
    }
}

?>
<div
    x-ref="dragContainer"
    class="absolute inset-0 top-[61px]"
    @mousedown="$js.startDrag($event)"
    @mousemove="$js.onDrag($event)"
    @mouseup="$js.endDrag()"
    x-data="{
        isDragging: false,
        dragTop: 0,
        dragHeight: 0,
        dragStartTime: '',
        dragEndTime: '',
        startTime:{{$start_time}},
        endTime:{{$end_time}},
        date: '{{$date->toDateString()}}'
    }"
>
    {{-- Draggable overlay --}}
    <template x-if="isDragging">
        <div
            class="absolute w-full pointer-events-none"
            :style="`top: ${dragTop}px; height: ${dragHeight}px;`"
        >
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20"/>

            <div class="w-full bg-zinc-200 dark:bg-zinc-950/50 overflow-hidden h-full">
                <div class="px-2">
                    <flux:heading class="text-[12px] leading-[14px] md:leading-4">
                        <span x-text="dragStartTime"></span>
                        <span class="hidden md:inline">-</span>
                        <span x-text="dragEndTime"></span>
                    </flux:heading>
                </div>
            </div>
        </div>
    </template>
</div>

@script
<script>
    const CalendarMetrics = (() => {
        const spacing = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--spacing')) * 16;
        return {
            spacing,
            headerHeight: 15 * spacing,
            hourHeight: 14 * spacing,
            intervalHeight: (14 * spacing) / 2, // 30-min interval
        };
    })();

    $js('startDrag', (event) => {
        const component = event.target.closest('[x-ref="dragContainer"]');
        if (!component) return;

        // Don't start drag on existing reservations
        if (event.target.closest('.reservation-slot')) return;

        const alpine = Alpine.$data(component);
        const rect = component.getBoundingClientRect();
        const relativeY = event.clientY - rect.top;

        const startY = snapToInterval(relativeY, true);

        alpine.isDragging = true;
        component._dragStartY = startY;
        component._dragCurrentY = startY;

        updateDragPosition(alpine, component);
    });

    $js('onDrag', (event) => {
        const component = event.target.closest('[x-ref="dragContainer"]');
        if (!component || !Alpine.$data(component).isDragging) return;

        const alpine = Alpine.$data(component);
        const rect = component.getBoundingClientRect();
        const relativeY = event.clientY - rect.top;

        component._dragCurrentY = snapToInterval(relativeY);
        updateDragPosition(alpine, component);
    });

    $js('endDrag', () => {
        const containers = document.querySelectorAll('[x-ref="dragContainer"]');

        containers.forEach(component => {
            const alpine = Alpine.$data(component);

            if (!alpine.isDragging) return;

            alpine.isDragging = false;
            const {intervalHeight} = CalendarMetrics;

            // On click set time for one hour
            if (alpine.dragHeight < intervalHeight) {
                let [hours, minutes] = String(alpine.dragStartTime).split(":").map(Number);
                if(alpine.endTime === hours+1 && minutes===30){
                    alpine.dragEndTime = `${String(hours + 1).padStart(2, "0")}:00`;
                }else{
                    alpine.dragEndTime = `${String(hours + 1).padStart(2, "0")}:${String(minutes).padStart(2, "0")}`;
                }
            }

            // Set data in form for reservation
            const reservationModal = Livewire.getByName('components.reservation.form-modal')[0];
            const reservationForm = Livewire.getByName('reservation.form')[0];
            if (reservationModal && reservationForm) {
                reservationModal.set('open_create_reservation', true);
                reservationForm.set('reservation.date', alpine.date)
                reservationForm.set('reservation.start_time', alpine.dragStartTime)
                reservationForm.set('reservation.end_time', alpine.dragEndTime)
            }
            // Reset
            component._dragStartY = 0;
            component._dragCurrentY = 0;
        });
    });

    function snapToInterval(pixels, start = false) {
        const {intervalHeight} = CalendarMetrics;
        const snapHour = (pixels) / intervalHeight;
        return start ? Math.floor(snapHour) * intervalHeight : Math.round(snapHour) * intervalHeight;
    }

    function updateDragPosition(alpine, component) {
        const start = Math.min(component._dragStartY, component._dragCurrentY);
        const end = Math.max(component._dragStartY, component._dragCurrentY);

        alpine.dragTop = start;
        alpine.dragHeight = end - start;

        // Calculate times
        alpine.dragStartTime = pixelsToTime(start, alpine.startTime);
        alpine.dragEndTime = pixelsToTime(end, alpine.startTime);
    }

    function pixelsToTime(pixels, startTime) {
        const {hourHeight} = CalendarMetrics;
        const totalMinutes = (pixels / hourHeight) * 60;
        const hours = Math.floor(totalMinutes / 60) + startTime;
        const minutes = Math.floor(totalMinutes % 60);
        return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
    }
</script>
@endscript
