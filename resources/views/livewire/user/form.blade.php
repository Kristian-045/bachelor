<?php

use App\Form\Inputs\TextInput;
use App\Form\Inputs\SwitchInput;
use App\Livewire\Forms\UserForm;
use App\Livewire\Traits\HasForm;
use App\Models\User;
use Livewire\Volt\Component;

new class extends Component {
    use HasForm;

    public User $user;
    public UserForm $form_data;
    public bool $is_modal = false;
    public bool $is_modal_opened = false;
    public ?string $referer = null;

    public function mount(User $user, bool $is_modal = false): void
    {
        $this->user = $user;
        $this->is_modal = $is_modal;
        $this->form_data->setDefaults($user);
        $this->referer = request()->headers->get('referer');
    }

    public function fields(): array
    {
        $fields = [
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

        if (auth()->user()->canPerform('manage', 'user')) {
            $fields[] = SwitchInput::make('form_data.is_verified', __('Email verified'));

            if (auth()->id() !== $this->user->id) {
                $fields[] = TextInput::make('form_data.password', __('Password'))
                    ->type('password');
                $fields[] = TextInput::make('form_data.password_confirmation', __('Confirm password'))
                    ->type('password');
            }
        }

        return $fields;
    }

    public function save(): void
    {
        $result = $this->form_data->update($this->user);

        $result->dispatch();

        if ($result->isSuccess()) {
            $this->redirect($this->referer ?? route('user.view', $this->user->id), navigate: true);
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
                        heading: __('Edit profile'),
                        button_text: __('Edit')
                    )"/>
                </form>
            </x-mary-modal>

            <x-mary-button :label="__('Edit profile')" @click="$wire.is_modal_opened = true"
                           class="w-full"
                           data-test="edit-profile-button"/>
        </div>
    @else
        <div class="box-padding">
            <form wire:submit="save">
                <x-form.section :section="$this->createMainSection(
                    fields: $this->fields(),
                    heading: __('Edit user'),
                    button_text: __('Edit')
                )"/>
            </form>
        </div>
    @endif
</div>
