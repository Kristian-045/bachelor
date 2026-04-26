@php
    use App\Models\CapacityReservation;use App\Models\User;
    if($reservation->reserver instanceof User) {
        $reservation->reserver->force_unmask = true;
    }
@endphp
<flux:menu class="min-w-[170px] max-w-[270px]">
    @if($reservation->capacity->title)
        <flux:menu.group>
            <flux:menu.item class="gap-3 pointer-events-none justify-center">
                {{ $reservation->capacity->title}}
            </flux:menu.item>
        </flux:menu.group>
    @endif
    <flux:menu.group>
        <flux:menu.item :href="$reservation->reserver_link"
            @class(['pointer-events-none'=> method_exists($reservation->reserver, 'trashed') && $reservation->reserver->trashed()])>
            <div class="flex items-center gap-3 ">
                <flux:icon.user class="w-5 h-5"/>
                <div>
                    <div class="flex flex-wrap gap-2">
                        <flux:heading size="md" class="font-semibold leading-tight">
                            {{ $reservation->reserver->name }}
                        </flux:heading>
                        @if(method_exists($reservation->reserver, 'trashed') && $reservation->reserver->trashed())
                            <flux:text>({{__('deleted')}})</flux:text>
                        @endif
                    </div>

                    <flux:text size="sm" class=" mt-0.5">
                        {{ __($reservation->reserver_type_name )}}
                    </flux:text>
                </div>
            </div>
        </flux:menu.item>
    </flux:menu.group>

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

    @auth
        @php
            $isAttending = $reservation->capacity->attendees->contains(auth()->id());
            $isReserver = $reservation->reserver_type === User::class && $reservation->reserver_id === auth()->id();
            $attendeePivot = $isAttending ? $reservation->capacity->attendees()->where('user_id', auth()->id())->first()?->pivot : null;

            $canShowAttend = auth()->user()->can('manageAttendees', [CapacityReservation::class, $reservation])
                || (!$isAttending && !$isReserver && auth()->user()->can('attend', [CapacityReservation::class, $reservation, auth()->user()]))
                || ($isAttending && auth()->user()->can('removeAttend', [CapacityReservation::class, $attendeePivot, $reservation]));
        @endphp

        @if($canShowAttend)
            <livewire:components.calendar.attend :reservation="$reservation"/>
        @endif
    @endauth

    @canany(['edit', 'delete'], $reservation)
        <flux:menu.group>
            @can('edit', $reservation)
                <flux:menu.item class="gap-3"
                                :href="route('reservation.edit',$reservation)">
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

@php
    if($reservation->reserver instanceof User) {
        $reservation->reserver->force_unmask = false;
    }
@endphp
