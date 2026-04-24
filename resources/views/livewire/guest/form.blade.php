<?php

use App\Form\Inputs\TextInput;
use App\Livewire\Forms\GuestForm;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use Livewire\Volt\Component;

new class extends Component {
    use HasForm;

    public Guest $guest;
    public GuestForm $form_data;
    public bool $is_modal = false;
    public bool $is_modal_opened = false;
    public ?string $referer = null;

    public function mount(Guest $guest, bool $is_modal = false): void
    {
        $this->guest = $guest;
        $this->is_modal = $is_modal;
        $this->form_data->setDefaults($guest);
        $this->referer = request()->headers->get('referer');
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.name', __('Name'))
                ->placeholder(__('John Doe'))
                ->required(),
            TextInput::make('form_data.email', __('Email'))
                ->placeholder(__('example@example.com'))
                ->required(),
            TextInput::make('form_data.phone', __('Phone number'))
                ->placeholder(__('0998 765 432 210'))
                ->required(),
        ];
    }

    public function save(): void
    {
        $result = $this->form_data->update($this->guest);

        $result->dispatch();

        if ($result->isSuccess()) {
            $this->redirect($this->referer ?? route('guest.view', $this->guest->id), navigate: true);
        }
    }
}; ?>

<div>
    @if($is_modal)
        <div class="contents">
            <x-mary-modal wire:model="is_modal_opened" without-trap-focus
                          box-class="md:w-[1000px] max-w-200!">
                <form wire:submit="save">
                    <x-form.section :section="$this->createMainSection(
                        fields: $this->fields(),
                        heading: __('Edit guest'),
                        button_text: __('Edit')
                    )"/>
                </form>
            </x-mary-modal>

            <x-mary-button :label="__('Edit guest')" @click="$wire.is_modal_opened = true"
                           class="w-full"
                           data-test="edit-guest-button-{{$guest->id}}"/>
        </div>
    @else
        <div class="box-padding">
            <form wire:submit="save">
                <x-form.section :section="$this->createMainSection(
                    fields: $this->fields(),
                    heading: __('Edit guest'),
                    button_text: __('Edit')
                )"/>
            </form>
        </div>
    @endif
</div>
