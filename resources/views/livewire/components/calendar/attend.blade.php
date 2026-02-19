<?php


use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Services\CapacityReservationService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public CapacityReservation $capacityReservation;
    public Reservation $reservation;

    public function mount(Reservation $reservation): void
    {
        //dd($reservation->capacity->attendees);
        $this->capacityReservation = $reservation->capacity;
    }

    public function attend(): void
    {
        $result = CapacityReservationService::attend($this->capacityReservation, auth()->user());
        $this->toast(...$result->toToast());
        $this->dispatch("reservation-slot-refresh-{$this->reservation->id}");
    }

    public function cancelAttendance(): void
    {
        $result = CapacityReservationService::cancelAttendance($this->capacityReservation, auth()->user());
        $this->toast(...$result->toToast());
        $this->dispatch("reservation-slot-refresh-{$this->reservation->id}");
    }

};
?>
<div>

    @if(!$capacityReservation->attendees->contains('id', auth()->id()))
        <flux:menu.item class="gap-3"
                        wire:click="attend()">
            <flux:icon.check-circle class="w-5 h-5"/>
            {{ __('Attend') }}
        </flux:menu.item>
    @else
        <flux:menu.item class="gap-3 cursor-pointer"
                        variant="danger"
                        wire:click="cancelAttendance()">
            <flux:icon.trash class="w-4 h-4"/>
            {{ __('Cancel attendance') }}
        </flux:menu.item>
    @endif
</div>

