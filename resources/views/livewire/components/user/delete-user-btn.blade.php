<?php

use App\Models\User;
use App\Services\UserService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public User $user;

    public function mount(User $user): void
    {
    }

    public function delete(): void
    {
        $result = UserService::delete($this->user);
        $result->redirectTo(route('user.view', $this->user->id));
        $this->toast(...$result->toToast());
    }
}
?>

<div>
    <x-mary-button :label="__('Deactivate account')"
                   class="btn-error btn-soft w-full"
                   wire:click="delete()"
    />
</div>
