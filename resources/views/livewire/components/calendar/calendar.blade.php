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

    public ?array $reservers = [];
    public array $sport_fields=[];
    public ?string $reserver_type = null;
    public ?int $reserver_id = null;
    public ?int $sport_field_id = null;

    public function mount($sport_fields = [], $reservers = []): void
    {
        if (count($sport_fields) == 1) {
            $this->sport_field_id = $sport_fields[0];
        }
        if (count($reservers) == 1){
            $this->reserver_type = $reservers[0]['reserver_type'];
            $this->reserver_id = $reservers[0]['reserver_id'];
        }
    }
};
?>

<div class="w-full">
    <livewire:components.reservation.form-modal
        :reserver_type="$reserver_type"
        :reserver_id="$reserver_id"
        :sport_field_id="$sport_field_id"/>
    <livewire:components.calendar.week-calendar lazy="on-load"
        :reservers="$reservers"
        :sport_fields="$sport_fields"/>
</div>
