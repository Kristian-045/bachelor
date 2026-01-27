<?php

use App\Models\GroupUser;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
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

    public array $reservation_template = [];
    public bool $modal = false;

    public function mount($reserver_type = null, $reserver_id = null, $sport_field_id = null): void
    {
        $this->reservation_template = [
            'reserver_id' => $reserver_id,
            'reserver_type' => $reserver_type,
            'sport_field_id' => $sport_field_id
        ];
    }

    #[On('close-create-reservation-template')]
    public function close(): void
    {
        $this->modal=false;
    }
};
?>

<div class="contents">
    @can('showCreate',[ReservationTemplate::class, $reservation_template])
        <x-mary-modal wire:model="modal" without-trap-focus
                      box-class="md:w-[1000px] max-w-200! max-h-[90vh]">
            <livewire:reservation-template.form :default_values="$reservation_template"/>
        </x-mary-modal>
        <flux:button @click="$wire.modal=true">
            {{__('Create reservation template')}}
        </flux:button>
    @endcan
</div>
