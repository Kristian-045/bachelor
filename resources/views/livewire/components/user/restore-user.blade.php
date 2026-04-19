<?php

use App\Models\User;
use App\Services\UserService;
use Livewire\Volt\Component;

new class extends Component {


    public User $user;

    public function mount(User $user): void
    {
    }

    public function restore(): void
    {
        $result = app(UserService::class)->restore($this->user);
        $result->dispatch();
        $this->redirect(route('user.view', $this->user->id), navigate: true);
    }
}
?>

<div>
    <x-mary-button :label="__('Restore account')"
                   class="btn-success btn-soft w-full"
                   wire:click="restore()"
    />
</div>
