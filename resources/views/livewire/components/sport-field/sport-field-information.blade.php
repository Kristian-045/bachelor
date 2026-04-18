<?php

use App\Models\SportField;
use Livewire\Volt\Component;

new class extends Component {
    public SportField $sportField;
}
?>

<div class="flex flex-col gap-4">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-4">
        <div class="flex items-center gap-2">
            <flux:icon.banknotes size="sm" variant="outline" class="text-black dark:text-white" />
            <div class="flex flex-col">
                <flux:text size="xs" class="text-zinc-500 dark:text-white/60">{{ __('Hourly rate') }}</flux:text>
                <flux:text weight="medium" class="text-black dark:text-white">{{ number_format($sportField->hourly_rate, 2) }} €</flux:text>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <flux:icon.users size="sm" variant="outline" class="text-black dark:text-white" />
            <div class="flex flex-col">
                <flux:text size="xs" class="text-zinc-500 dark:text-white/60">{{ __('Capacity') }}</flux:text>
                <flux:text weight="medium" class="text-black dark:text-white">{{ $sportField->capacity ?? '-' }}</flux:text>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <flux:icon.clock size="sm" variant="outline" class="text-black dark:text-white" />
            <div class="flex flex-col">
                <flux:text size="xs" class="text-zinc-500 dark:text-white/60">{{ __('Reservation duration') }}</flux:text>
                <flux:text weight="medium" class="text-black dark:text-white">
                    {{ $sportField->min_booking_duration ?? '-' }} - {{ $sportField->max_booking_duration ?? '-' }} min
                </flux:text>
            </div>
        </div>
    </div>

    <div class="border-t border-zinc-200 dark:border-zinc-700 my-2"></div>

    <livewire:components.universal.contact-information :model="$sportField" />
</div>
