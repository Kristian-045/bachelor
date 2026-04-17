<?php


use App\Data\ActionResult;
use App\Models\CapacityReservation;
use App\Models\Reservation;
use App\Models\ReservationAttendee;
use App\Models\User;
use App\Services\CapacityReservationService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public CapacityReservation $capacityReservation;
    public Reservation $reservation;
    public ?ReservationAttendee $attendeePivot = null;
    public bool $isMyReservation;
    public bool $isAttending;

    public function mount(Reservation $reservation): void
    {
        $this->capacityReservation = $reservation->capacity;
        $this->setData();
    }

    public function setData(): void
    {
        $this->isMyReservation = $this->reservation->reserver_type === User::class
            && $this->reservation->reserver_id === auth()->id();

        $this->attendeePivot = $this->capacityReservation->attendees
            ->first()?->pivot;

        $this->isAttending = $this->attendeePivot !== null;
    }

    public function attend(CapacityReservationService $service): void
    {
        $result = $service->attend($this->capacityReservation, auth()->user());
        if ($result->status === 'success') {
            $this->setData();
        }
        $this->toast(...$result->toToast());
        $this->dispatch("reservation-slot-refresh-{$this->reservation->id}");
    }

    public function cancelAttendance(CapacityReservationService $service): void
    {
        if (!$this->isAttending) {
            $result = ActionResult::warning(__('toast.not_attending_self'));
            $this->toast(...$result->toToast());
            return;
        }
        $result = $service->cancelAttendance($this->attendeePivot);
        if ($result->status === 'success') {
            $this->setData();
        }
        $this->toast(...$result->toToast());
        $this->dispatch("reservation-slot-refresh-{$this->reservation->id}");

        //refresh whole calendar so it can be removed if needed
        if (request()->headers->get('referer') === route('reservation.my-reservation')) {
            $this->dispatch("calendar-refresh");
        }
    }

};
?>


<span class="contents">
    @auth
        @php
            $canManage = auth()->user()->can('manage-attendees', [CapacityReservation::class, $reservation]);
            $showAttend = !$isAttending && !$isMyReservation;
            $showCancel = $isAttending;
        @endphp

        @if($canManage || $showAttend || $showCancel)
            <flux:menu.group>
                @if($canManage)
                    <flux:menu.item class="gap-3"
                                    :href="route('reservation.view', $reservation->id)">
                        <flux:icon.user-group class="w-5 h-5"/>
                        {{ __('Manage attendees') }}
                    </flux:menu.item>
                @endif

                @if($showAttend)
                    <flux:menu.item class="gap-3"
                                    wire:click="attend()">
                        <flux:icon.check-circle class="w-5 h-5"/>
                        {{ __('Attend') }}
                    </flux:menu.item>
                @endif

                @if($showCancel)
                    <flux:menu.item class="gap-3 cursor-pointer"
                                    variant="danger"
                                    wire:click="cancelAttendance()">
                        <flux:icon.trash class="w-4 h-4"/>
                        {{ __('Cancel attendance') }}
                    </flux:menu.item>
                @endif
            </flux:menu.group>
        @endif
    @endauth
</span>
