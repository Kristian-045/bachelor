<?php

use App\Models\Reservation;
use App\Services\ReservationService;
use Mary\Traits\Toast;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new
#[Layout('components.layouts.sidebar')]
class extends Component {
    use Toast;

    public Reservation $reservation;

}
?>
<div>
    <x-slot:sidebar>
        <div class="mt-3 space-y-2">

            <flux:heading size="lg" class=""> {{ __('Reservation details') }} </flux:heading>

            <x-reservation.infromation :reservation="$reservation"/>

            <flux:separator class="my-4"/>

            <livewire:components.reservation.reservation-action :reservation="$reservation"/>

        </div>
    </x-slot:sidebar>

    <x-slot:content>

    </x-slot:content>
</div>
