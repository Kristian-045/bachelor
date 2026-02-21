<?php

use App\Models\Reservation;
use App\Models\User;
use App\Queries\ReservationQuery;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;


new
#[Layout('components.layouts.sidebar')]
class extends Component {
    public User $user;
    public array $filters;

    public function mount(User $user): void
    {
        $this->filters['reservation'] = [
            'filter' => [
                'reservers' => [
                    ['reserver_id' => $user->id, 'reserver_type' => User::class]
                ]
            ]];
        $this->filters['group-user'] = [
            'filter' => [
                'user_id' => $user->id
            ]];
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
            @if($user->id === auth()->id())
                <livewire:components.user.change-password/>
            @endif
            @can('delete',$user)
                <livewire:components.user.delete-user-btn :user="$user"/>
            @endcan
            @can('restore',$user)
                <livewire:components.user.restore-user :user="$user"/>
            @endcan
        </div>
    </x-slot:sidebar>
    <x-slot:content>
        <div class="grid box-padding gap-5 2xl:grid-cols-2 pt-2">
            @can('viewDetails',$user)
                <x-card>
                    <flux:heading class="text-[20px] px-4">{{__('User reservations')}}</flux:heading>
                    <flux:separator class="mt-2"/>
                    <livewire:components.table.reservation-table :filter="$filters['reservation']"/>
                </x-card>
                <x-card>
                    <flux:heading class="text-[20px] px-4">{{__('User groups')}}</flux:heading>
                    <flux:separator class="mt-2"/>
                    <livewire:components.table.group-user-table :filter="$filters['group-user']"/>
                </x-card>
            @else
                <x-card class="box-padding">
                    <div class="text-center py-10">
                        <flux:heading class="text-[18px]">
                            {{ __('Access denied') }}
                        </flux:heading>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ __('You do not have permission to view user details.') }}
                        </p>
                    </div>
                </x-card>
            @endcan
        </div>
    </x-slot:content>
</div>
