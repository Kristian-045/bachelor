<?php

use App\Data\FormSectionEnum;
use App\Form\FormSection;
use App\Form\Inputs\TextInput;
use Livewire\Volt\Component;

new class extends Component {



    public ?string $test;
    public ?string $guest_name='value';

    public array $form_data = [];

    protected function rules(): array
    {
        return [
            'form_data.test'=>'required|min:4',
        ];
    }
    protected function validationAttributes()
    {
        return [
            'form_data.test' => 'description',
        ];
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.hello', 'Guest Name')
                ->placeholder('Enter full name')
                ->required(),
            TextInput::make('form_data.test', 'Guest Name')
                ->placeholder('Enter full name')
                ->required(),
            FormSection::make(FormSectionEnum::Default, [
                TextInput::make('guest_name', 'Guest Name')
                    ->placeholder('Enter full name')
                    ->required(),
            ])
        ];
    }

    public function save()
    {
        $this->validate();
    }
}
?>

<div class="p-6  ">

    <form wire:submit="save" class="space-y-4">
        <x-form.section :fields="$this->fields()"
                        :type="FormSectionEnum::Main"
                        :heading="__('Login')"
                        :button_text="__('create')"
        />

    </form>
</div>
