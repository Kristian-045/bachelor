<?php

use Livewire\Volt\Component;

new class extends Component {
}
?>
<flux:button @click="$js.openModal()"
             class="cursor-pointer">
    {{__('Create reservation')}}
</flux:button>
@script
<script>
    $js('openModal', () => {
        const reservationModal = Livewire.getByName('components.reservation.form-modal')[0];
        if (reservationModal) {
            reservationModal.set('open_create_reservation', true);
        }
    })
</script>
@endscript
