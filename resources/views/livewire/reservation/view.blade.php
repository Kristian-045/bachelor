<?php

use App\Data\ReservationType;
use App\Models\CapacityReservation;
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
    public array $filters = [];

    public function mount(Reservation $reservation): void
    {
        if ($reservation->type === ReservationType::Capacity) {
            $this->filters['attendees'] = [
                'filter' => [
                    'capacity_reservation_id' => $reservation->capacity->id
                ]
            ];
        }
    }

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
        <div class="grid box-padding gap-5 2xl:grid-cols-2 pt-2">
            @if($reservation->type === ReservationType::Capacity)

                @can('manage-attendees', [CapacityReservation::class, $reservation])
                    <x-card :scrollable="false">
                        <flux:heading class="text-[20px] px-4">{{__('Attendees')}}</flux:heading>
                        <flux:separator class="my-2"/>
                        <div class="px-4 py-2">
                            <livewire:components.attendee.add-attendees :reservation="$reservation->capacity"/>
                        </div>
                        <livewire:components.table.attendees-table :filter="$filters['attendees']"/>

                    </x-card>
                @endcan
            @else
                <x-card class="box-padding">
                    <div class="text-center py-10">
                        <flux:heading class="text-[18px]">
                            {{ __('No additional data') }}
                        </flux:heading>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ __('There is currently no extra information available for this reservation.') }}
                        </p>
                    </div>
                </x-card>
            @endif
        </div>
    </x-slot:content>
</div>
