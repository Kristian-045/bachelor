<?php

use App\Form\FormSection;
use App\Form\Inputs\TextInput;
use App\Livewire\Forms\GuestForm;
use App\Livewire\Forms\ReservationForm;
use App\Livewire\Traits\HasForm;
use App\Livewire\Traits\HasReservationForm;
use App\Models\Guest;
use App\Models\Reservation;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast, HasForm, HasReservationForm;

    public bool $is_creating = true;
    public bool $is_modal = false;
    public ?Reservation $reservation = null;
    public ReservationForm $reservation_data;
    public GuestForm $guest_data;
    public array $default_values = [];
    public ?string $referer = null;

    #[\Livewire\Attributes\Url]
    public ?string $token = null;

    public function mount(?Reservation $reservation = null, array $default_values = [], bool $is_modal = false): void
    {
        if ($reservation && $reservation->exists) {
            $this->is_creating = false;
        }

        $this->is_modal = $is_modal;
        $this->default_values = $default_values;

        $this->reservation_data->token = $this->token;

        $this->referer = request()->headers->get('referer');

        $this->initSharedOptions();

        $this->reservation_data->setDefaults($this->options, $reservation, $default_values);

        $this->initReserver($this->reservation_data);
    }

    public function fields(): array
    {
        $fields = [];
        //guest form
        $fields[] = FormSection::make([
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
            ->style('md:col-span-2 border-b border-base-200 pb-6');

        // Add shared fields
        return array_merge($fields, $this->getSharedReservationFields());
    }

    public function save()
    {
        if ($this->is_creating && !auth()->check()) {
            $result = $this->reservation_data->storeAsGuest($this->guest_data);
        } else if ($this->is_creating) {
            $result = $this->reservation_data->store();
        } else {
            $result = $this->reservation_data->update($this->reservation);
        }

        dd('result details', $result->isSuccess(), $this->is_modal, $this->is_creating, (!$this->is_modal || !$this->is_creating));

        $this->toast(...$result->toToast());
        $this->dispatch('close-create-reservation');

        if ($result->isSuccess()) {
            $this->resetValidation();
        }
        if ($result->isSuccess() && (!$this->is_modal || !$this->is_creating)) {
             $this->redirect($this->referer ?? route('home'), navigate: true);
        }

        $this->reservation_data->setDefaults($this->options, $this->reservation, $this->default_values);
    }
}
?>

<div class="box-padding">
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading: $is_creating ? __('Create reservation') : __('Edit reservation'),
            button_text: $is_creating ? __('Create') : __('Edit')
        )"/>
    </form>
</div>
