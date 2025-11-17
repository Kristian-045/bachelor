<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\FileUpload;
use App\Form\Inputs\Select;
use App\Form\Inputs\TextArea;
use App\Form\Inputs\TextInput;
use App\Http\Requests\SportFieldRequest;
use App\Models\SportField;
use Livewire\Volt\Component;

new class extends Component {

    public SportField $sport_field;
    public array $form_data = [];
    public bool $is_creating = true;

    public array $options = [];

    public function mount(?SportField $sport_field): void
    {
        if ($sport_field && $sport_field->exists) {
            $this->form_data = $sport_field->toArray();
            $this->is_creating = false;
        }
        $this->options['booking_durations'] = [];
    }

    public function rules(): array
    {
        return (new SportFieldRequest())->rules();
    }

    public function validationAttributes(): array
    {
        return (new SportFieldRequest())->validationAttributes();
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.name', __('Name'))
                ->placeholder(__('Football club')),
            FileUpload::make('form_data.image', __('Image')),
            FormSection::make([
                TextInput::make('form_data.capacity', __('Capacity'))
                    ->type('number')
                    ->placeholder(__('Number')),
                TextInput::make('form_data.hourly_rate', __('Hourly rate'))
                    ->type('number')
                    ->placeholder(__('Number')),
            ]),
            FormSection::make([
                Select::make('form_data.min_booking_duration', __('Minimal booking duration'))
                    ->options($this->options['booking_durations'])
                    ->icon('o-clock'),
                Select::make('form_data.max_booking_duration', __('Maximal booking duration'))
                    ->options($this->options['booking_durations'])
                    ->icon('o-clock'),
            ]),


            FormSection::make([
                TextInput::make('form_data.contact_information.name', __('Contact person') . ' - ' . __('Name')),
                TextInput::make('form_data.contact_information.email', __('Contact person') . ' - ' . __('Email'))
                    ->type('email'),
                TextInput::make('form_data.contact_information.phone', __('Contact person') . ' - ' . __('Phone number'))
            ])->style('md:col-span-2 py-6 border-y border-base-200'),

            FormSection::make([
                FormSection::make([
                    TextInput::make('form_data.s')
                ])->layout(FormSectionLayoutEnum::Flex)
                ->style('md:col-span-2 ')
            ])->style('md:col-span-2 pb-6 border-b border-base-200'),

            TextArea::make('form_data.description', __('Description'))
                ->placeholder(__('Description')),
            TextArea::make('form_data.rules', __('Rules'))
                ->placeholder(__('Rules'))
        ];
    }
}
?>

<div class="box-padding">
    <form wire:submit="save">
        <x-form.section :fields="$this->fields()"
                        :type="FormSectionEnum::Main"
                        :heading="$is_creating?__('Create sport field'):__('Edit sport field')"
                        :button_text="$is_creating?__('Create'):__('Edit')"
        />
    </form>
</div>
