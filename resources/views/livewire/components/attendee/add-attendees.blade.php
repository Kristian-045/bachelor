<?php

use App\Data\ActionResult;
use App\Models\CapacityReservation;
use App\Models\User;
use App\Services\CapacityReservationService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    // Selected user
    public ?int $user_searchable_id = null;

    // Options list
    public Collection $usersSearchable;

    public CapacityReservation $reservation;

    public function mount(CapacityReservation $reservation)
    {
        $this->reservation = $reservation;
        $this->search();
    }

    public function search(string $value = '')
    {
        $this->usersSearchable = User::whereDoesntHave('capacityReservations', function ($query) {
            $query->where('capacity_reservations.id', $this->reservation->id);
        })
            ->where(function ($query) use ($value) {
                $query->where('name', 'like', "%$value%")
                    ->orWhere('email', 'like', "%$value%");
            })
            ->orderBy('name')
            ->take(5)
            ->get();
    }

    public function attachUser(): void
    {
        if (!$this->user_searchable_id) {
            $result = ActionResult::warning(__('toast.attendee_no_user_selected'));
            $this->toast(...$result->toToast());
            return;
        }

        $user = User::find($this->user_searchable_id);

        if (!$user) {
            $result = ActionResult::error(__('toast.attendee_user_not_found'));
            $this->toast(...$result->toToast());
            return;
        }

        $service = app(CapacityReservationService::class);
        $result = $service->attend($this->reservation, $user);

        $this->user_searchable_id = null;

        $this->dispatch('attendees-refresh');

        $this->toast(...$result->toToast());

        $this->search();
    }
};
?>


<div>
    @can('manageAttendees', $reservation)
        <flux:text class="pb-2">
            {{ __('Add attendees') }}
        </flux:text>

        <x-mary-choices
            class="w-full"
            wire:model="user_searchable_id"
            :options="$usersSearchable"
            option-label="name"
            option-sub-label="email"
            :placeholder="__('Search ...')"
            searchable
            single
        >
            <x-slot:append>
                <x-mary-button
                    wire:click="attachUser"
                    :label="__('Append')"
                    icon="o-plus"
                    class="join-item"
                />
            </x-slot:append>
        </x-mary-choices>
    @endcan
</div>

