<?php

use App\Form\FormSection;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationRequest;
use App\Livewire\Forms\GuestForm;
use App\Livewire\Traits\HasForm;
use App\Livewire\Traits\HasReservationForm;
use App\Models\Guest;
use App\Models\Reservation;
use App\Services\GroupService;
use App\Services\GuestService;
use App\Services\ReservationService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast, HasForm, HasReservationForm;

    public bool $is_creating = true;
    public ?string $redirect_to = null;
    public Reservation $reservation;
    public GuestForm $guest_data;
    public ?array $default_values = null;
    public ?string $referer = null;

    #[\Livewire\Attributes\Url]
    public string $token;

    public function mount(?Reservation $reservation = null, ?array $default_values = []): void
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


//    public function boot(): void
//    {
//        $afterCallbacks = (new ReservationRequest())->after();
//        $this->withValidator(function ($validator) use ($afterCallbacks) {
//            foreach ($afterCallbacks as $callback) {
//                $validator->after($callback);
//            }
//        });
//    }

    public function fields(): array
    {
        $fields = [];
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

    private function setData(): void
    {
        $this->referer = request()->headers->get('referer');
        $this->redirect_to = request()->query('return');

        $this->initSharedOptions();
    }

    public function save()
    {
        if ($this->is_creating && !auth()->check()) {
            $this->createGuest();
        }

        $service = app(ReservationService::class);
        $result = $this->is_creating
            ? $service->store($this->reservation_data)
            : $service->update($this->reservation, $this->reservation_data, $this->token ?? null);

        $this->toast(...$result->toToast());
        $this->dispatch('close-create-reservation');

        if ($this->redirect_to) {
            return redirect($this->redirect_to);
        }

        if (!$this->is_creating) {
            return redirect($this->referer);
        }

        if ($this->default_values !== null) {
            $this->reservation_data = array_merge($this->reservation_data, $this->default_values);
        }

        $this->setData();
    }

    /**
     * Create guest for non-authenticated users
     */
    protected function createGuest(): void
    {
        $guest =$this->guest_data->store();
        $this->reservation_data['reserver_id'] = $guest->data->id;
        $this->reservation_data['reserver_type'] = Guest::class;
    }
}
?>

<div class="box-padding">
    @if ($errors->any())
        <div class="mt-2 space-y-1 text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading: $is_creating ? __('Create reservation') : __('Edit reservation'),
            button_text: $is_creating ? __('Create') : __('Edit')
        )"/>
    </form>
</div>
