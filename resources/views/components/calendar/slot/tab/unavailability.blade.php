<flux:menu class="min-w-[170px] max-w-[270px]">


    <flux:menu.group>
        <flux:menu.item class="gap-3" :href="route('sport-field.view',$reservation->sportField)">
            <flux:icon.map-pin class="w-5 h-5"/>
            {{ $reservation->sportField->name }}
        </flux:menu.item>

        <flux:menu.item class="gap-3 pointer-events-none">
            <flux:icon.calendar class="w-5 h-5"/>
            {{ $reservation->start_time->format('j. n. Y') }}
        </flux:menu.item>

        <flux:menu.item class="gap-3 pointer-events-none">
            <flux:icon.clock class="w-5 h-5"/>
            {{ $reservation->start_time->format('H:i') }} – {{ $reservation->end_time->format('H:i') }}
        </flux:menu.item>
    </flux:menu.group>

    @canany(['edit', 'delete'], $reservation)
        <flux:menu.group>
            @can('edit', $reservation)
                <flux:menu.item class="gap-3"
                                :href="route('reservation.edit',$reservation).'?return=' .request()->header('referer')">
                    <flux:icon.pencil-square class="w-4 h-4"/>
                    {{ __('Edit') }}
                </flux:menu.item>
            @endcan

            @can('delete', $reservation)
                <flux:menu.item class="gap-3 cursor-pointer" variant="danger"
                                wire:click="delete()">
                    <flux:icon.trash class="w-4 h-4"/>
                    {{ __('Delete') }}
                </flux:menu.item>
            @endcan
        </flux:menu.group>
    @endcanany
</flux:menu>
