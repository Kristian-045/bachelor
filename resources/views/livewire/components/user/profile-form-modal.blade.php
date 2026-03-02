<?php


use App\Form\Inputs\TextInput;
use App\Livewire\Traits\HasForm;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use HasForm, Toast;

    public User $user;
    public array $form_data = [];
    public bool $is_modal_opened = false;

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
                Rule::unique(User::class, 'email')->ignore($this->user->id),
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
        $result = UserService::update($this->user, $validated_data);
        $this->toast(...$result->toToast());
        $this->redirect(route('user.view', $this->user->id), navigate: true);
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
