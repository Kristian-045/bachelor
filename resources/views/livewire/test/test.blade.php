<?php

use App\Form\FormSection;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationRequest;
use App\Livewire\Traits\HasReservationForm;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use App\Services\GuestService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
}
?>

<div class="box-padding">

    <livewire:components.table.attendees-table
        :reservation="\App\Models\CapacityReservation::findOrFail(1)"/>
</div>
