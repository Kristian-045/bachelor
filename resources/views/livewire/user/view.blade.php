<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;


new
#[Layout('components.layouts.sidebar')]
class extends Component {
    public User $user;

    public function mount(string $user_id): void
    {
        $this->user = User::withTrashed()->findOrFail($user_id);
    }
}
?>
<div>
    <x-slot:sidebar>
        <flux:heading size="lg" class="pt-3">
            {{ __('User information') }}
        </flux:heading>
        @if ($user->trashed())
            <div class="mt-1">
                <x-mary-badge class="badge-error badge-soft" :value="__('This user is deactivated')"/>
            </div>
        @endif
        <x-profile.information
            :name="$user->name"
            :email="$user->email"
            :phone="$user->phone"
        />

        <flux:separator class="my-4"/>
        <div class="grid gap-y-2">
            @can('update',$user)
                <livewire:components.user.profile-form-modal :user="$user"/>
            @endcan
            @can('delete',$user)
                <livewire:components.user.delete-user-btn :user="$user"/>
            @endcan
        </div>


    </x-slot:sidebar>
    <x-slot:content>

    </x-slot:content>
</div>
