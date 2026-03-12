<?php

use App\Form\Inputs\TextInput;
use App\Livewire\Forms\UserForm;
use App\Livewire\Traits\HasForm;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use HasForm, Toast;

    public User $user;
    public UserForm $form_data;
    public bool $is_modal_opened = false;

    public function mount(User $user): void
    {
        $this->form_data->setDefaults($user);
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
        $result = $this->form_data->update($this->user);
        $this->toast(...$result->toToast());
        if ($result->isSuccess()) {
            $this->redirect(route('user.view', $this->user->id), navigate: true);
        }
    }

}
?>
<div class="contents">
    <x-mary-modal wire:model="is_modal_opened" without-trap-focus
                  box-class="md:w-[1000px] max-w-200!">
        <form wire:submit="save">
            <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading:__('Edit profile'),
            button_text: __('Edit')
        )"/>
        </form>
    </x-mary-modal>

    <x-mary-button :label="__('Edit profile')" @click="$wire.is_modal_opened = true"/>
</div>
