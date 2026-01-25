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
use App\Livewire\Traits\HasForm;
use App\Models\SportField;
use App\Services\SportFieldService;
use App\Services\TimeService;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new class extends Component {
    use Toast, WithFileUploads, HasForm;

    public SportField $sport_field;
    public array $form_data = [];
    public bool $is_creating = true;

    public function mount(?SportField $sport_field): void
    {
        if ($sport_field && $sport_field->exists) {
            $this->form_data = $sport_field->toArray();
            $this->is_creating = false;
        } else {
            $this->setDefaultValues();
        }
    }

    public function setDefaultValues(): void
    {
        $first_time_option = TimeService::getMinutesOptions()[0]['id'];
        $this->form_data = [
            'min_booking_duration' => $first_time_option,
            'max_booking_duration' => $first_time_option,
            'opening_hours' => array_fill(0, 7, [
                'closed' => false,
                'open' => '06:00',
                'close' => '22:00',
            ]),
        ];
    }

    public function rules(): array
    {
        return (new SportFieldRequest())->rules();
    }

    public function messages(): array
    {
        return (new SportFieldRequest())->messages();
    }

    public function validationAttributes(): array
    {
        return (new SportFieldRequest())->validationAttributes();
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.name', __('Name'))
                ->placeholder(__('Football club'))
                ->required(),
            FileUpload::make('form_data.image', __('Image')),
            FormSection::make([
                TextInput::make('form_data.capacity', __('Capacity'))
                    ->type('number')
                    ->placeholder(__('Number')),
                TextInput::make('form_data.hourly_rate', __('Hourly rate'))
                    ->type('number')
                    ->placeholder(__('Number'))
                    ->required(),
            ]),
            FormSection::make([
                Select::make('form_data.min_booking_duration', __('Minimal booking duration'))
                    ->options(TimeService::getMinutesOptions())
                    ->icon('o-clock'),
                Select::make('form_data.max_booking_duration', __('Maximal booking duration'))
                    ->options(TimeService::getMinutesOptions())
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
        $this->validate();

        $result = $this->is_creating
            ? SportFieldService::create($this->form_data)
            : SportFieldService::update($this->form_data, $this->sport_field);
        if ($result->data !== null) {
            $result->redirectTo(route('sport-field.view', $result->data->id));
        }
        $this->toast(...$result->toToast());
    }
}
?>

<div class="box-padding">
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading: $is_creating?__('Create sport field'):__('Edit sport field'),
            button_text: $is_creating?__('Create'):__('Edit')
        )"/>
    </form>
</div>
