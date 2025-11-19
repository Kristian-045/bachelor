<?php

use App\Models\Reservation;
use Livewire\Volt\Component;

new class extends Component {

    public Reservation $reservation;

    public function mount(Reservation $reservation): void
    {
    }
}
?>
<flux:menu class="min-w-[200px] p-4 space-y-2">
    <div class="border-b border-zinc-300 dark:border-zinc-800 pb-2">
        <div class="flex items-center gap-2">
            <flux:icon.user class="w-5 h-5 text-primary-500"/>
            <div>
                <flux:heading size="md" class="font-semibold leading-tight">
                    {{ $reservation->reserver->name }}
                </flux:heading>
                <flux:text size="sm" class="text-zinc-500 mt-0.5">
                    {{ $reservation->reserver_type_name }}
                </flux:text>
            </div>
        </div>

    </div>

    <div class="space-y-2 text-sm">
        <div class="flex items-center gap-2">
            <flux:icon.map-pin class="w-5 h-5 text-primary-500"/>
            <span>{{ $reservation->sportField->name }}</span>
        </div>

        <div class="flex items-center gap-2">
            <flux:icon.calendar class="w-5 h-5 text-primary-500"/>
            <span>{{ $reservation->start_time->format('j. n. Y') }}</span>
        </div>

        <div class="flex items-center gap-2">
            <flux:icon.clock class="w-5 h-5 text-primary-500"/>
            <span>
                    {{ $reservation->start_time->format('H:i') }} – {{ $reservation->end_time->format('H:i') }}
                </span>
        </div>
    </div>

    <div class="pt-3 border-t border-zinc-300 dark:border-zinc-700 grid grid-cols-2 gap-2">
        @can('edit',$reservation)
            <flux:button size="sm" :href="route('reservation.edit',$reservation).'?return='.urlencode(request()->path()) ">{{ __('Edit') }}</flux:button>
        @endcan
        <flux:button size="sm" variant="danger">{{ __('Delete') }}</flux:button>
    </div>
</flux:menu>
