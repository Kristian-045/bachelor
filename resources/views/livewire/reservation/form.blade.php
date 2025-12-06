<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\Select;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationRequest;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Services\GuestService;
use App\Services\ReservationService;
use App\Services\TimeService;
use Carbon\Carbon;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast, HasForm;

    public bool $is_creating = true;
    public ?string $redirect_to = null;
    public Reservation $reservation;
    public array $reservation_data = [];
    public array $guest_data = [];
    public ?array $default_values = null;
    public ?string $referer = null;

    public array $options = [];

    #[\Livewire\Attributes\Url]
    public string $token;


    public function mount(?Reservation $reservation = null,
                          ?array       $default_values = []): void
    {
        if ($reservation && $reservation->exists) {
            $this->reservation_data = $reservation->toArray();
            $this->is_creating = false;
        }
        if ($default_values) {
            $this->reservation_data = array_merge($this->reservation_data, $default_values);
        }

        $this->setData();
    }

    public function rules(): array
    {
        return (new ReservationRequest())->rules();
    }

    public function validationAttributes(): array
    {
        return (new ReservationRequest())->validationAttributes();
    }


    public function boot(): void
    {
        $afterCallbacks = (new ReservationRequest())->after();
        $this->withValidator(function ($validator) use ($afterCallbacks) {
            foreach ($afterCallbacks as $callback) {
                $validator->after($callback);
            }
        });
    }

    public function fields(): array
    {
        return [
            // reserver - guest
            FormSection::make([
                TextInput::make('guest_data.name', __('Name'))
                    ->placeholder(__('John Doe'))
                    ->required(),
                TextInput::make('guest_data.email', __('Email'))
                    ->placeholder(__('example@example.com'))
                    ->required(),
                TextInput::make('guest_data.phone', __('Phone number'))
                    ->placeholder(__('0998 765 432 210'))
                    ->required(),
            ])->visible(fn() => !auth()->check() && $this->is_creating)
                ->heading(
                    __('Enter guest details') . ' ' . __('or') . ' ' .
                    '<a class="underline" href="' . route('login') . '">' . __('Login') . '</a>')
                ->style('md:col-span-2 border-b border-base-200 pb-6'),

            // reserver - user/group
            FormSection::make([
                Select::make('reservation_data.reserver', __('For'))
                    ->options($this->options['reservers']),
            ])->visible(fn() => auth()->check() && $this->is_creating)
                ->style('md:col-span-2'),


            TextInput::make('reservation_data.date', __('Date'))
                ->type('date'),
            FormSection::make([
                Select::make('reservation_data.start_time', __('Start time'))
                    ->options($this->options['time'])
                    ->option_label('id')
                    ->icon('o-clock'),
                Select::make('reservation_data.end_time', __('End time'))
                    ->options($this->options['time'])
                    ->option_label('id')
                    ->icon('o-clock'),
            ])->layout(FormSectionLayoutEnum::Flex),
            Select::make('reservation_data.sport_field_id', __('Sport field'))
                ->options($this->options['sport_fields'])
        ];
    }

    private function setData(): void
    {
        $this->referer = request()->headers->get('referer');
        // time
        $this->options['time'] = TimeService::getTimeOptions();
        if (isset($this->reservation_data['start_time'])) {
            if (isset($this->reservation)) {
                $this->reservation_data['start_time'] = $this->reservation->start_time;
            } else {
                $this->reservation_data['start_time'] = Carbon::parse($this->reservation_data['start_time']);
            }
            $this->reservation_data['date'] = $this->reservation_data['start_time']->format('Y-m-d');
            $this->reservation_data['start_time'] = $this->reservation_data['start_time']->format('H:i');
        } else {
            $this->reservation_data['date'] = Carbon::now()->format('Y-m-d');
        }
        if (isset($this->reservation_data['end_time'])) {
            if (isset($this->reservation)) {
                $this->reservation_data['end_time'] = $this->reservation->end_time;
            } else {
                $this->reservation_data['end_time'] = Carbon::parse($this->reservation_data['end_time']);
            }
            $this->reservation_data['end_time'] = $this->reservation_data['end_time']->format('H:i');
        }
        $this->reservation_data['start_time'] ??= $this->options['time'][0]['id'];
        $this->reservation_data['end_time'] ??= $this->options['time'][2]['id'];

        // reservers
        $this->options['reservers'] = ReservationService::getReserverOptions();
        $this->reservation_data['reserver_id'] ??= auth()->id();
        $this->reservation_data['reserver_type'] ??= User::class;

        $this->reservation_data['reserver'] =
            $this->reservation_data['reserver_id'] . ':' .
            $this->reservation_data['reserver_type'];

        // sport fields
        $this->options['sport_fields'] = SportField::all();
        $this->reservation_data['sport_field_id'] ??=
            data_get($this->options, 'sport_fields.0.id');

        $this->redirect_to = request()->query('return');
    }

    public function save()
    {
        $this->validate();
        if ($this->is_creating && !auth()->check()) $this->createGuest();

        $result = $this->is_creating
            ? ReservationService::create($this->reservation_data)
            : ReservationService::update($this->reservation, $this->reservation_data, $this->token ?? null);

        $this->toast(...$result->toToast());
        $this->dispatch('close-create-reservation');

        if ($this->redirect_to) {
            return redirect($this->redirect_to);
        } else if (!$this->is_creating) {
            return redirect($this->referer);
        } else {
            if ($this->default_values) {
                $this->reservation_data = array_merge($this->reservation_data, $this->default_values);
            }
            $this->setData();
        }
    }

    public function updatedReservationDataReserver($value): void
    {
        [$id, $type] = explode(':', $value);
        $this->reservation_data['reserver_id'] = $id;
        $this->reservation_data['reserver_type'] = $type;
    }

    public function updatedReservationDataSportFieldId($value): void
    {
        $this->reservation_data['sport_field_id'] = (int)$value;
    }

    public function createGuest(): void
    {
        $guest_id = GuestService::create($this->guest_data)->id;
        $this->reservation_data['reserver_id'] = $guest_id;
        $this->reservation_data['reserver_type'] = Guest::class;
    }
}
?>

<div class="box-padding">
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading:$is_creating?__('Create reservation'):__('Edit reservation'),
            button_text: $is_creating?__('Create'):__('Edit')
        )"/>
    </form>
</div>
