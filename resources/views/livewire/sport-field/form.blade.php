<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\FileUpload;
use App\Form\Inputs\OpeningHoursInput;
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
                OpeningHoursInput::make('form_data.opening_hours.1')
                    ->dayIndex(1),
                OpeningHoursInput::make('form_data.opening_hours.2')
                    ->dayIndex(2),
                OpeningHoursInput::make('form_data.opening_hours.3')
                    ->dayIndex(3),
                OpeningHoursInput::make('form_data.opening_hours.4')
                    ->dayIndex(4),
                OpeningHoursInput::make('form_data.opening_hours.5')
                    ->dayIndex(5),
                OpeningHoursInput::make('form_data.opening_hours.6')
                    ->dayIndex(6),
                OpeningHoursInput::make('form_data.opening_hours.0')
                    ->dayIndex(0),
            ])->style('py-6 border-y border-base-200')
                ->layoutStyle('!grid-cols-1 md:grid-cols-2')
                ->heading(__('Opening hours')),

            FormSection::make([
                FormSection::make([
                    TextInput::make('form_data.contact_information.name', __('Name')),
                    TextInput::make('form_data.contact_information.email', __('Email'))
                        ->type('email'),
                    TextInput::make('form_data.contact_information.phone', __('Phone number')),
                ])->style('pb-6 md:py-6 border-b md:border-y border-base-200')
                    ->layoutStyle('!grid-cols-1 md:grid-cols-2')
                    ->heading(__('Contact person')),
                TextArea::make('form_data.description', __('Description'))
                    ->placeholder(__('Description')),
            ])->style('')
                ->layoutStyle('!grid-cols-1 md:grid-cols-2'),
        ];
    }

    public function save()
    {
        dd($this->form_data);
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
