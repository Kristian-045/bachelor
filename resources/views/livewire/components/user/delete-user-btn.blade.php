<?php

use App\Models\User;
use App\Services\UserService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public User $user;

    #[On('deactivate-user-account')]
    public function delete(): void
    {
        $isSelf = $this->user->id === auth()->id();

        $result = app(UserService::class)->destroy($this->user);
        $this->toast(...$result->toToast());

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
    <livewire:components.universal.confirm-action
        event="deactivate-user-account"
        :title="__('Deactivate account')"
        :text="__('Do you really want to deactivate this account?')"
        :button-label="__('Deactivate account')"
    />
</div>
