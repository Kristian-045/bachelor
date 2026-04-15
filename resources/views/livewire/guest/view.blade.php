<?php

use App\Models\Guest;
use App\Models\Reservation;
use App\Queries\ReservationQuery;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;


new
#[Layout('components.layouts.sidebar')]
class extends Component {
    public Guest $guest;
    public array $filters;

    public function mount(Guest $guest): void
    {
        $this->filters['reservation'] = [
            'filter' => [
                'reservers' => [
                    ['reserver_id' => $guest->id, 'reserver_type' => Guest::class]
                ]
            ]];
    }

}
?>
<div>
    <x-slot:sidebar>
        <flux:heading size="lg" class="pt-3">
            {{ __('Guest information') }}
        </flux:heading>
        @if ($guest->trashed())
            <div class="mt-1">
                <x-mary-badge class="badge-error badge-soft" :value="__('This guest is deactivated')"/>
            </div>
        @endif
        <x-profile.information
            :name="$guest->name"
            :email="$guest->email"
            :phone="$guest->phone"
        />
        <flux:separator class="my-4"/>
        <div class="grid gap-y-2">
            @can('update',$guest)
                <livewire:components.guest.edit-guest :guest="$guest"/>
            @endcan
            @can('delete',$guest)
                <livewire:components.guest.delete-guest :guest="$guest"/>
            @endcan
            @can('restore',$guest)
                <livewire:components.guest.restore-guest :guest="$guest"/>
            @endcan
        </div>
    </x-slot:sidebar>
    <x-slot:content>
        <div class="grid box-padding gap-5 pt-2">
            @can('viewDetails',$guest)
                <x-card>
                    <flux:heading class="text-[20px] px-4">{{__('User reservations')}}</flux:heading>
                    <flux:separator class="mt-2"/>
                    <livewire:components.table.reservation-table :filter="$filters['reservation']"/>
                </x-card>
            @else
                <x-card class="box-padding">
                    <div class="text-center py-10">
                        <flux:heading class="text-[18px]">
                            {{ __('Access denied') }}
                        </flux:heading>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ __('You do not have permission to view guest details.') }}
                        </p>
                    </div>
                </x-card>
            @endcan
        </div>
    </x-slot:content>
</div>
