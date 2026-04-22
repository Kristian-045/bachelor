<?php

use App\Models\Reservation;
use App\Services\ReservationService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new class extends Component {


    public Reservation $reservation;

    #[\Livewire\Attributes\Url]
    public ?string $token = null;

    #[\Livewire\Attributes\Url(as: 'return')]
    public ?string $redirect_url = null;

    public function delete(): void
    {
        $service = app(ReservationService::class);
        $result = $service->destroy($this->reservation, $this->token);
        $result->dispatch();
        $this->redirect(route($this->redirect_url ?? 'home'), navigate: true);
    }
}
?>
<div class="mt-4 grid gap-2">
    @can('edit', [Reservation::class, $reservation])
        <x-mary-button
                data-test="edit-reservation-button"
                :link="route('reservation.edit', ['reservation' => $reservation, 'token' => $token])">
            {{ __('Edit') }}
        </x-mary-button>
    @endcan

    @can('delete', [Reservation::class, $reservation])
        <x-mary-button data-test="delete-reservation-button" wire:click="delete" class="btn-error btn-soft">
            {{ __('Delete') }}
        </x-mary-button>
    @endcan
</div>

