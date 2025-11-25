<?php

use App\Models\Reservation;
use Livewire\Volt\Component;

new class extends Component {
    public Reservation $reservation;

    public function mount(Reservation $reservation): void
    {

    }
}
?>

{{--todo--}}
<div>
    todo reservation
    <p>{{json_encode($reservation)}}</p>
</div>
