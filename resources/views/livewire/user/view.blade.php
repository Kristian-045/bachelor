<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;


new
#[Layout('components.layouts.sidebar')]
class extends Component {
    public User $user;

    public function mount(User $user): void
    {

    }
}
?>
<div>
    <x-slot:sidebar>
        <flux:heading size="lg" class="pt-3">
            {{ __('User information') }}
        </flux:heading>
        <x-profile.information
            :name="$user->name"
            :email="$user->email"
            :phone="$user->phone"
        />

        <flux:separator class="my-4"/>
        @can('delete',$user)
            <div>
                <livewire:components.user.delete-user-btn :user="$user"/>
            </div>
        @endcan

    </x-slot:sidebar>
    <x-slot:content>

    </x-slot:content>
</div>
