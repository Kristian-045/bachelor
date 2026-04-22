<?php

use App\Models\User;
use App\Services\UserService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component {


    public User $user;

    #[On('deactivate-user-account')]
    public function delete(): void
    {
        $isSelf = $this->user->id === auth()->id();

        $result = app(UserService::class)->destroy($this->user);
        $result->dispatch();

        if ($result->isSuccess()) {
            if ($isSelf) {
                $this->redirect(route('home'), navigate: true);
            } else {
                $this->redirect(route('user.view', $this->user->id), navigate: true);
            }
        }
    }
}
?>

<div>
    <x-universal.confirm-action
        event="deactivate-user-account"
        :title="__('Deactivate account')"
        :text="__('Do you really want to deactivate this account?')"
        :buttonLabel="__('Deactivate account')"
        buttonDataTest="deactivate-account-button"
        confirmDataTest="confirm-deactivate-account-{{ $user?->id }}"
    />
</div>
