<?php

use App\Models\Guest;
use App\Services\GuestService;
use App\Services\UserService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component {


    public Guest $guest;

    #[On('confirm-delete-guest')]
    public function delete(): void
    {
        $service = app(GuestService::class);
        $result = $service->destroy($this->guest);
        $result->dispatch();
        $this->redirect(route('guest.view', $this->guest), navigate: true);
    }
}
?>

<div>
    <x-universal.confirm-action
        event="confirm-delete-guest"
        :title="__('Deactivate guest')"
        :text="__('Are you sure you want to deactivate this guest?')"
        :buttonLabel="__('Deactivate guest')"
    />
</div>
