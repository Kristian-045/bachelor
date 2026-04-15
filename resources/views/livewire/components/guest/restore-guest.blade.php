<?php

use App\Models\Guest;
use App\Services\GuestService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Guest $guest;

    public function restore(): void
    {
        $result = app(GuestService::class)->restore($this->guest);
        $this->toast(...$result->toToast());
        $this->redirect(route('guest.view', $this->guest), navigate: true);
    }
}
?>

<div>
    <x-mary-button :label="__('Restore guest')"
                   class="btn-success btn-soft w-full"
                   wire:click="restore()"
    />
</div>
