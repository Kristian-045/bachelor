<?php

use App\Http\Requests\ReservationRequest;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\SportField;
use App\Models\User;
use App\Services\GuestService;
use App\Services\ReservationService;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public ?int $id = null;
    public array $reservation =[];

    public array $guest = [
        'name' => '',
        'email' => '',
        'phone' => '',
    ];

    public array $reserver_options = [];
    public ?string $reserver_selected_option;
    public Collection $sport_field_options;

    public int $config_start_time;
    public int $config_end_time;
    public array $time_options = [];

    public function mount(array $reservation = []): void
    {
        $this->reservation = array_merge([
            'reserver_id' => null,
            'reserver_type' => null,
            'sport_field_id' => null,
            'date' => null,
            'start_time' => null,
            'end_time' => null,
            'notes' => null,
        ], $this->reservation);

        $this->config_start_time = config('reservation.start_time_hour');
        $this->config_end_time = config('reservation.end_time_hour');
        for ($i = $this->config_start_time; $i < $this->config_end_time; $i++) {
            $this->time_options[] = ['id' => sprintf('%02d:00', $i)];
            $this->time_options[] = ['id' => sprintf('%02d:30', $i)];
        }

        $this->reserver_options = ReservationService::getReserverOptions();
        $this->sport_field_options = SportField::all();

        $this->setDefaultValues();
    }

    public function rules(): array
    {
        return (new ReservationRequest())->rules();
    }

    public function messages(): array
    {
        return (new ReservationRequest())->messages();
    }


    private function setDefaultValues(): void
    {
        if (!$this->reservation['start_time']) {
            $this->reservation['start_time'] = sprintf('%02d:00', $this->config_start_time);
        }
        if (!$this->reservation['end_time']) {
            $this->reservation['end_time'] = date('H:i', strtotime($this->reservation['start_time'] . ' +1 hour'));
        }
        if (!$this->reservation['sport_field_id']) {
            $this->reservation['sport_field_id'] = $this->sport_field_options[0]?->id ?? null;
        }

        if ($this->reserver_options)
        if (!$this->reservation['reserver_id'] || !$this->reservation['reserver_type']) {
            $this->reservation['reserver_id'] = auth()->id();
            $this->reservation['reserver_type'] = User::class;
        }
        $this->reserver_selected_option = $this->reservation['reserver_id'] . ':' . $this->reservation['reserver_type'];
    }

    public function save()
    {
        $this->validate();

        if (!auth()->check()) $this->createGuest();

        $result = ReservationService::create($this->reservation);
        $this->toast(...$result->toToast());

        $this->dispatch('close-create-reservation');
    }

    public function createGuest(): void
    {
        $guest_id = GuestService::create($this->guest)->id;
        $this->reservation['reserver_id'] = $guest_id;
        $this->reservation['reserver_type'] = \App\Models\Guest::class;
    }

    public function updatedReservationSportFieldId($value): void
    {
        $this->reservation['sport_field_id'] = (int)$value;
    }

    public function updatedReserverSelectedOption($value): void
    {
        [$id, $type] = explode(':', $value);
        $this->reservation['reserver_id'] = $id;
        $this->reservation['reserver_type'] = $type;
    }

    #[On('create-reservation')]
    public function setReservationData($date, $start_time, $end_time): void
    {
        $this->reservation['date'] = $date;
        $this->reservation['start_time'] = $start_time;
        $this->reservation['end_time'] = $end_time;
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
                        <flux:select wire:model="reserver_selected_option">
                            @foreach($reserver_options as $reserver)
                                <flux:select.option
                                    value="{{$reserver['id'].':'.$reserver['type']}}">
                                    @if($reserver['type']===Group::class)
                                        {{__('Group')}} -
                                    @else
                                        {{__('You')}} -
                                    @endif
                                    {{$reserver['name']}}
                                </flux:select.option>
                            @endforeach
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
                <div class="max-w-1/2">
                    <flux:label class="pb-[5px]">{{__('Start time')}}</flux:label>
                    <x-mary-select class="bg-base-200 text-muted mary-input-icon"
                                   wire:model="reservation.start_time"
                                   option-label="id"
                                   :options="$time_options"
                                   icon="o-clock"/>
                </div>
                <div class="max-w-1/2">
                    <flux:label class="pb-[5px]">{{__('End time')}}</flux:label>
                    <x-mary-select class="bg-base-200 text-muted mary-input-icon"
                                   wire:model="reservation.end_time"
                                   :options="$time_options"
                                   option-label="id"
                                   icon="o-clock"/>
                </div>
            </div>

            <div>
                <flux:label class="pb-[5px]">{{__('Sport field')}}</flux:label>
                <flux:select wire:model="reservation.sport_field_id">
                    @foreach($sport_field_options as $sport_field)
                        <flux:select.option value="{{$sport_field->id}}">
                            {{$sport_field->name}}
                        </flux:select.option>
                    @endforeach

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
