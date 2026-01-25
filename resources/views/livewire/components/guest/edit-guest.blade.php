<?php

use App\Form\Inputs\TextInput;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Services\GuestService;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use HasForm, Toast;

    public Guest $guest;
    public array $form_data = [];
    public bool $is_modal_opened = false;

    public function mount(Guest $guest): void
    {
        $this->form_data = $guest->toArray();
    }

    protected function rules(): array
    {
        return [
            'form_data.name' => [
                'required',
                'string',
                'max:255',
            ],

            'form_data.email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
            ],

            'form_data.phone' => [
                'nullable',
                'max:32',
            ],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'form_data.name' => __('Name'),
            'form_data.email' => __('Email'),
            'form_data.phone' => __('Phone number'),
        ];
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.name', __('Name'))
                ->placeholder(__('John Doe'))
                ->required(),
            TextInput::make('form_data.email', __('Email'))
                ->placeholder(__('name@example.com'))
                ->type('email')
                ->required(),
            TextInput::make('form_data.phone', __('Phone number'))
                ->placeholder(__('phone_number_placeholder')),
        ];
    }

    public function save(): void
    {
        $validated_data = $this->validate()['form_data'];
        $result = GuestService::update($this->guest, $validated_data);

        // redirect to guest view page
        $result->redirectTo(route('guest.view', $this->guest->id));
        $this->toast(...$result->toToast());
    }

}
?>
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

    <x-mary-button :label="__('Edit guest')" @click="$wire.is_modal_opened = true"/>
</div>
