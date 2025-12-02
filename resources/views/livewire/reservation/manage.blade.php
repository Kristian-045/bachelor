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

<div>
    <livewire:reservation.form :reservation="$reservation"></livewire:reservation.form>
</div>
