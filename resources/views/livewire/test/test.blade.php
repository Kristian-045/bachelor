<?php

use App\Form\FormSection;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationRequest;
use App\Livewire\Traits\HasReservationForm;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\User;
use App\Services\GuestService;
use App\Services\ReservationService;
use Carbon\Carbon;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use HasForm, Toast, HasReservationForm;

    protected bool $isTemplate = false;
    public bool $is_creating = true;
    public ?Reservation $reservation = null;

    public array $reservation_data = [];
    public array $guest_data = [];
    public array $options = [];

    public ?string $redirect_to = null;
    public ?string $referer = null;

    public function mount(?Reservation $reservation = null): void
    {
        $this->referer = request()->headers->get('referer');
        $this->redirect_to = request()->query('return');

        if ($reservation && $reservation->exists) {
            $this->reservation = $reservation;
            $this->reservation_data = $reservation->toArray();
            $this->is_creating = false;
        }

        $this->initSharedOptions();
        $this->initDefaultTimes();
        $this->initReserver();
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
        return array_merge(
            $this->guestFields(),
            $this->reservationFields()
        );
    }

    protected function guestFields(): array
    {
        return [
            FormSection::make([
                TextInput::make('guest_data.name', __('Name'))
                    ->required(),
                TextInput::make('guest_data.email', __('Email'))
                    ->required(),
                TextInput::make('guest_data.phone', __('Phone number'))
                    ->required(),
            ])
                ->visible(fn() => !auth()->check() && $this->is_creating)
                ->heading(__('Enter guest details')),
        ];
    }

    protected function initDefaultTimes(): void
    {
        $start = Carbon::parse($this->options['time'][0]['id']);
        if (count($this->options) > 2) {
            $end = Carbon::parse($this->options['time'][2]['id']);
        } else {
            $end = $start;
        }

        $this->reservation_data['date'] ??= now()->format('Y-m-d');
        $this->reservation_data['start_time'] ??= $start->format('H:i');
        $this->reservation_data['end_time'] ??= $end->format('H:i');
    }

    protected function initReserver(): void
    {
        if (!auth()->check()) {
            return;
        }

        $this->reservation_data['reserver_id'] ??= auth()->id();
        $this->reservation_data['reserver_type'] ??= User::class;
    }

    public function save()
    {
        $this->validate();

        if ($this->is_creating && !auth()->check()) {
            $this->createGuest();
        }

        $result = $this->is_creating
            ? ReservationService::create($this->reservation_data)
            : ReservationService::update($this->reservation, $this->reservation_data);


        $this->toast(...$result->toToast());
        $this->dispatch('close-create-reservation');

        if ($this->redirect_to) {
            return redirect($this->redirect_to);
        }

        if (!$this->is_creating) {
            return redirect($this->referer);
        }

        $this->reset('reservation_data', 'guest_data');
        $this->initDefaultTimes();
    }

    protected function createGuest(): void
    {
        $guest = GuestService::create($this->guest_data)->data;

        $this->reservation_data['reserver_id'] = $guest->id;
        $this->reservation_data['reserver_type'] = Guest::class;
    }
};
?>

<div class="box-padding">
    <form wire:submit="save">
        <x-form.section
            :section="$this->createMainSection(
                fields: $this->fields(),
                heading: $is_creating ? __('Create reservation') : __('Edit reservation'),
                button_text: $is_creating ? __('Create') : __('Update')
            )"
        />
    </form>
</div>
