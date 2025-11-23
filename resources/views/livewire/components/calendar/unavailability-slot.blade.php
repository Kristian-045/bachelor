<?php

use App\Models\SportFieldUnavailability;
use App\Services\SportFieldUnavailabilityService;
use Livewire\Volt\Component;

new class extends Component {
    use \Mary\Traits\Toast;

    public SportFieldUnavailability $unavailability;

    public function mount($unavailability): void
    {
    }

    public function delete(): void
    {
        $result = SportFieldUnavailabilityService::delete($this->unavailability);
        $this->toast(...$result->toToast());
        $this->dispatch('calendar-refresh',refresh:true);
    }
}
?>

<flux:dropdown position="left" align="center">
    <button class="flex w-full h-full overflow-hidden cursor-pointer"
            @mousedown.stop>
        <div class="w-full h-full">
            <flux:heading class="px-2">{{$unavailability->reason}}</flux:heading>
            <x-placeholder-pattern
                class="absolute inset-0 size-full stroke-gray-900/30 dark:stroke-neutral-100/30 bg-red-400/20"/>
        </div>
    </button>

    <flux:menu class="min-w-[230px] max-w-[270px]">
        <flux:menu.group>
            <flux:menu.item class="gap-3 pointer-events-none">
                <flux:icon.no-symbol class="w-5 h-5"/>
                {{ $unavailability->reason }}
            </flux:menu.item>

            <flux:menu.item class="gap-3 pointer-events-none">
                <flux:icon.calendar class="w-5 h-5"/>
                {{ $unavailability->start_time->format('j. n. Y H:i') }}
            </flux:menu.item>

            <flux:menu.item class="gap-3 pointer-events-none">
                <flux:icon.calendar class="w-5 h-5"/>
                {{ $unavailability->end_time->format('j. n. Y H:i') }}
            </flux:menu.item>
        </flux:menu.group>

        @canany(['edit', 'delete'], $unavailability)
            <flux:menu.group>
                @can('update', $unavailability)
                    <flux:menu.item class="gap-3"
                                    :href="route('sport-field-unavailability.edit', $unavailability)">
                        <flux:icon.pencil-square class="w-4 h-4"/>
                        {{ __('Edit') }}
                    </flux:menu.item>
                @endcan

                @can('delete',$unavailability)
                    <flux:menu.item class="gap-3 cursor-pointer" variant="danger"
                                    wire:click="delete()">
                        <flux:icon.trash class="w-4 h-4"/>
                        {{ __('Delete') }}
                    </flux:menu.item>
                @endcan
            </flux:menu.group>
        @endcanany
    </flux:menu>

</flux:dropdown>
