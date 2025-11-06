<?php

use App\Models\Reservation;
use App\Services\GuestService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public ?int $id = null;
    public array $reservation = [
        'reserver_id' => null,
        'reserver_type' => null,
        'sport_field_id' => null,
        'date' => null,
        'start_time' => null,
        'end_time' => null,
        'notes' => null,
    ];

    public array $guest = [
        'name' => null,
        'email' => null,
        'phone' => null,
    ];

    public array $reserver_options = [];
    public ?string $reserver_selected_option;


    public function mount(array $reservation = [], array $guest = []): void
    {
        $this->reservation = array_merge($this->reservation, $reservation);
        $this->guest = array_merge($this->guest, $guest);
    }

    public function save()
    {
        if (!auth()->check()) {
            $guest_id = GuestService::create($this->guest)->id;
            $this->reservation['reserver_id'] = $guest_id;
            $this->reservation['reserver_type'] = \App\Models\Guest::class;

            Reservation::create($this->reservation);
            return;
        }


    }

}
?>

<div class="box-padding mb-3">
    <div class="flex flex-col items-center">
        <div class="w-full max-w-[930px] mb-5">
            <flux:heading size="xl">
                @if($id)
                    {{__('Edit reservation')}}
                @else
                    {{__('Create reservation')}}
                @endif
            </flux:heading>
        </div>
        <form wire:submit="save()"
              class="grid md:grid-cols-2 items-start gap-6 max-w-[930px] w-full ">


            <div class="md:col-span-2">
                @auth
                    <div class=" md:w-1/2 ">
                        <flux:label class="pb-[5px]">{{__('For')}}</flux:label>
                        <flux:select>

                        </flux:select>
                    </div>
                @endauth
                @guest
                    <flux:heading size="lg" class="pb-3">
                        {{__('Enter guest details').' '.__('or')}}
                        <a class="underline" href="{{route('login')}}">{{__('Login')}}</a>
                    </flux:heading>
                    <div class="grid md:grid-cols-2 gap-6">
                        <flux:input
                            wire:model="guest.name"
                            :label="__('Name')"
                            type="text"
                            required
                            :placeholder="__('Adam Novák')"
                        />
                        <flux:input
                            wire:model="guest.email"
                            :label="__('Email')"
                            type="email"
                            required
                            :placeholder="__('adam@example.com')"
                        />
                        <flux:input
                            wire:model="guest.phone"
                            :label="__('Phone number')"
                            type="tel"
                            required
                            :placeholder="__('0998 765 432 210')"
                        />
                    </div>
                @endguest
                <flux:separator class="mt-6"/>
            </div>
            <flux:input
                wire:model="reservation.date"
                :label="__('Date')"
                type="date"
                required
            />

            <div class="flex gap-6 items-start">
                <flux:input
                    wire:model="reservation.start_time"
                    label="{{__('Start time')}}"
                    type="time"
                />
                <flux:input
                    wire:model="reservation.end_time"
                    label="{{__('End time')}}"
                    type="time"
                />
            </div>

            <div>
                <flux:label class="pb-[5px]">{{__('Sport field')}}</flux:label>
                <flux:select wire:model="reservation.sport_field_id">
                    <flux:select.option value="1">
                        test
                    </flux:select.option>
                </flux:select>
            </div>

            <flux:button variant="primary" type="submit" class="w-full mt-[25px]">
                @if($id)
                    {{ __('Edit') }}
                @else
                    {{ __('Create') }}
                @endif
            </flux:button>
        </form>
    </div>
</div>
