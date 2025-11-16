<?php

use App\Models\GroupUser;
use App\Models\Reservation;
use App\Queries\ReservationQuery;
use App\Services\CalendarService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;

new class extends Component {

    public array $reservation = [];
    public bool $open_create_reservation = false;

    public function mount($reserver_type = null, $reserver_id = null, $sport_field_id = null): void
    {
        $this->reservation = [
            'reserver_id' => $reserver_id,
            'reserver_type' => $reserver_type,
            'sport_field_id' => $sport_field_id
        ];
    }
};
?>

<div>
    @can('showCreate',[Reservation::class, $reservation])
        <x-mary-modal wire:model="open_create_reservation" without-trap-focus
                      box-class="md:w-[1000px] max-w-200!">
            <livewire:reservation.form :default_values="$reservation"/>
        </x-mary-modal>
    @endcan
</div>
@script
    <script>
        $wire.on('close-create-reservation', () => {
            console.log('hello')
            $wire.open_create_reservation = false;
        });
    </script>
@endscript
