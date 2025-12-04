<?php


use App\Form\Inputs\TextInput;
use App\Livewire\Traits\HasForm;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component {
    use HasForm;

    public User $user;
    public array $form_data = [];

    public function mount(User $user): void
    {
        $this->form_data = $user->toArray();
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
                Rule::unique(User::class)->ignore($this->user->id),
            ],
        ];
    }


    protected function validationAttributes(): array
    {
        return [
            'form_data.name' => __('Name'),
            'form_data.email' => __('Email'),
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
                ->placeholder(__('phone_number_placeholder'))
        ];
    }


    public function save()
    {

    }

}
?>
<div>
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading:__('Edit profile'),
            button_text: __('Edit')
        )"/>
    </form>
</div>
