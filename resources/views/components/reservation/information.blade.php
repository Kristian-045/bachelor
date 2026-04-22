{{-- Basic reservation info --}}
@php
    use App\Data\ReservationType;
    if($reservation->type === ReservationType::Capacity && $reservation->reserver instanceof \App\Models\User) {
        $reservation->reserver->force_unmask = true;
    }
@endphp
<div>
    <flux:heading size="sm" class="opacity-75">{{ __('Reserver') }}</flux:heading>
    <flux:link :href="$reservation->reserverLink" wire:navigate class="text-base font-medium">{{ $reservation->reserverName }}</flux:link>
</div>

<div>
    <flux:heading size="sm" class="opacity-75">{{ __('Sport field') }}</flux:heading>
    <flux:link :href="route('sport-field.view', $reservation->sportField)" wire:navigate class="text-base font-medium">{{ $reservation->sportField->name}}</flux:link>
</div>

<div>
    <flux:heading size="sm" class="opacity-75">{{ __('Date') }}</flux:heading>
    <p class="text-base font-medium">{{ $reservation->date }}</p>
</div>

<div>
    <flux:heading size="sm" class="opacity-75">{{ __('Time') }}</flux:heading>
    <p class="text-base font-medium">
        {{ $reservation->startTimeOnly }} - {{ $reservation->endTimeOnly }}
    </p>
</div>

<div>
    <flux:heading size="sm" class="opacity-75">{{ __('Reservation type') }}</flux:heading>
    <p class="text-base font-medium">{{ __('reservation_'.$reservation->type->value) }}</p>
</div>

{{-- Expansion attributes (Capacity/Unavailability) --}}
@if($reservation->expansion?->extensionAttributes)
    <flux:separator class="my-4"/>
    <flux:heading size="sm" class="opacity-75">{{ __('Additional details') }}</flux:heading>
    <div class="mt-2 space-y-2">
        @foreach($reservation->expansion->extensionAttributes as $key => $value)
            <div>
                <flux:heading size="sm"
                              class="opacity-75">{{ __(ucfirst(str_replace('_', ' ', $key))) }}</flux:heading>
                <p class="text-base font-medium">{{ $value }}</p>
            </div>
        @endforeach
    </div>
@endif
