<?php

use App\Models\User;
use App\Services\UserService;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public User $user;

    public function mount(User $user): void
    {
    }

    #[On('deactivate-user-account')]
    public function delete(): void
    {
        $isSelf = $this->user->id === auth()->id();

        $result = UserService::delete($this->user);

        if ($isSelf && $result->isSuccess()){
            $this->redirect(route('home'), navigate: true);
        }

        $this->toast(...$result->toToast());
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
