<?php

use App\Models\Reservation;
use App\Services\ReservationService;
use Mary\Traits\Toast;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new class extends Component {
    use Toast;

    public Reservation $reservation;

    #[\Livewire\Attributes\Url]
    public ?string $token = null;

    #[\Livewire\Attributes\Url(as: 'return')]
    public ?string $redirect_url = null;

    public function mount(Reservation $reservation): void
    {
    }

    public function delete(): void
    {
        $result = ReservationService::delete($this->reservation, $this->token);
        $this->toast(...$result->toToast());
        $this->redirect(route($this->redirect_url ?? 'home'));
    }
}
?>
<div class="mt-4 grid gap-2">
    @can('edit', [Reservation::class, $reservation])
        <x-mary-button
            :link="route('reservation.edit', ['reservation' => $reservation, 'token' => $token])">
            {{ __('Edit') }}
        </x-mary-button>
    @endcan

    @can('delete', [Reservation::class, $reservation])
        <x-mary-button wire:click="delete" class="btn-error btn-soft">
            {{ __('Delete') }}
        </x-mary-button>
    @endcan
</div>

