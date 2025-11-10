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

    public ?string $reserver_type = null;
    public ?int $reserver_id = null;
    public ?int $sport_field_id = null;


    public function mount($reserver_type = null, $reserver_id = null, $sport_field_id = null): void
    {
        $this->reserver_type = $reserver_type;
        $this->reserver_id = $reserver_id;
        $this->sport_field_id = $sport_field_id;
    }
};
?>

<div class="w-full">
    <livewire:components.reservation.form-modal
        :reserver_type="$reserver_type"
        :reserver_id="$reserver_id"
        :sport_field_id="$sport_field_id"/>
    <livewire:components.calendar.week-calendar
        :reserver_type="$reserver_type"
        :reserver_id="$reserver_id"
        :sport_field_id="$sport_field_id"/>
</div>
