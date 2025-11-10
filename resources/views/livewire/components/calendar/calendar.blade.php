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

    public ?array $filter_reservers = [];
    public ?string $reserver_type = null;
    public ?int $reserver_id = null;
    public ?int $sport_field_id = null;


    public function mount($reserver_type = null,
                          $reserver_id = null,
                          $sport_field_id = null,
                          $filter_reservers=[]): void
    {
    }
};
?>

<div class="w-full">
    <livewire:components.reservation.form-modal
        :reserver_type="$reserver_type"
        :reserver_id="$reserver_id"
        :sport_field_id="$sport_field_id"/>
    <livewire:components.calendar.week-calendar
        :filter_reservers="$filter_reservers"
        :reserver_type="$reserver_type"
        :reserver_id="$reserver_id"
        :sport_field_id="$sport_field_id"/>
</div>
