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
        document.getElementById('create_reservation_modal').showModal();
    })
</script>
@endscript
