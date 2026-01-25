<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Data\ReservationType;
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

    public function messages(): array
    {
        return (new ReservationRequest())->messages();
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
                ->options($this->options['sport_fields']),


            Select::make('reservation_data.type', __('Reservation type'))
                ->options($this->options['type'])
                ->option_label('label')
                ->option_value('value')
                ->conditionalFields(ReservationType::Unavailability->name, [
                    TextInput::make('reservation_data.type_data.reason', __('Reason')),
                ])
                ->conditionalFields(ReservationType::Capacity->name, [
                    TextInput::make('reservation_data.type_data.cost', __('Cost'))
                        ->type('number')
                        ->step('0.01'),
                    TextInput::make('reservation_data.type_data.max_people', __('Max people'))
                        ->type('number')
                ])
                ->visible(fn() => count($this->options['type']) > 1),
        ];
    }

    private function setData(): void
    {
        $this->referer = request()->headers->get('referer');
        $this->redirect_to = request()->query('return');

        $this->setTimeOptions();
        $this->setReserverOptions();
        $this->setSportFieldOptions();
        $this->setReservationType();
    }

    private function setReservationType(): void
    {
        $this->options['type'] = ReservationService::allowedTypesForSelect();

        if ($this->is_creating) {
            // New reservation: empty type_date
            $this->reservation_data['type_data'] = [];
            $this->reservation_data['type'] = $this->options['type'][0]['value'];
        } else {
            $typeEnum = $this->reservation->type;
            if ($typeEnum->relation()) {
                $this->reservation_data['type_data'] = $this->reservation->{$typeEnum->relation()}?->toArray() ?? [];
            } else {
                $this->reservation_data['type_data'] = [];
            }
        }
    }

    private function setTimeOptions(): void
    {
        $this->options['time'] = TimeService::getTimeOptions();

        $start = $this->getParsedTime('start_time', 0);
        $end = $this->getParsedTime('end_time', 2);

        $this->reservation_data['date'] = $start->format('Y-m-d');
        $this->reservation_data['start_time'] = $start->format('H:i');
        $this->reservation_data['end_time'] = $end->format('H:i');
    }

    private function getParsedTime(string $key, int $defaultIndex): Carbon
    {
        if (!empty($this->reservation_data[$key])) {
            return isset($this->reservation)
                ? $this->reservation->{$key}
                : Carbon::parse($this->reservation_data[$key]);
        }

        return Carbon::parse($this->options['time'][$defaultIndex]['id']);
    }

    private function setReserverOptions(): void
    {
        $this->options['reservers'] = ReservationService::getReserverOptions();

        $this->reservation_data['reserver_id'] ??= auth()->id();
        $this->reservation_data['reserver_type'] ??= User::class;

        $this->reservation_data['reserver'] =
            "{$this->reservation_data['reserver_id']}:{$this->reservation_data['reserver_type']}";
    }

    private function setSportFieldOptions(): void
    {
        $fields = SportField::all();
        $this->options['sport_fields'] = $fields;

        $this->reservation_data['sport_field_id'] ??= $fields->first()?->id;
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
        }
//        if updating
        if (!$this->is_creating) {
            return redirect($this->referer);
        }

        if ($this->default_values !== null) {
            $this->reservation_data = array_merge($this->reservation_data, $this->default_values);
        }
        $this->setData();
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
        $guest_id = GuestService::create($this->guest_data)->data->id;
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
