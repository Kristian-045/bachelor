<?php

use App\Models\Guest;
use App\Services\GuestService;
use App\Services\UserService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Guest $guest;

    public function mount(Guest $guest): void
    {
    }

    public function delete(): void
    {
        $result = GuestService::delete($this->guest);
        $result->redirectTo(route('reservation.my-reservation'));
        $this->toast(...$result->toToast());
    }
}
?>

<div>
    <x-mary-button :label="__('Delete guest')"
                   class="btn-error btn-soft w-full"
                   wire:click="delete()"
    />
</div>
