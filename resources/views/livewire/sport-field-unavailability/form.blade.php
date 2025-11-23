<?php

use App\Form\Inputs\Select;
use App\Form\Inputs\TextInput;
use App\Http\Requests\SportFieldUnavailabilityRequest;
use App\Livewire\Traits\HasForm;
use App\Models\SportField;
use App\Models\SportFieldUnavailability;
use App\Services\SportFieldUnavailabilityService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use HasForm, Toast;

    public SportField $sport_field;
    public SportFieldUnavailability $sport_field_unavailability;
    public Collection $sport_fields_options;
    public array $form_data;
    public bool $is_creating = true;

    public function mount(?SportFieldUnavailability $sport_field_unavailability): void
    {
        $this->sport_fields_options = SportField::all();
        $this->form_data['sport_field_id'] = $sport_field->id ??
            ($this->sport_fields_options->get(0)->id ?? null);

        if ($sport_field_unavailability && $sport_field_unavailability->exists) {
            $this->form_data = $sport_field_unavailability->toArray();
            $this->form_data['start_time'] = Carbon::parse($this->form_data['start_time'])->format('Y-m-d\TH:i');
            $this->form_data['end_time'] = Carbon::parse($this->form_data['end_time'])->format('Y-m-d\TH:i');
            $this->is_creating = false;
        }
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.reason', __('Reason'))
                ->placeholder(__('Cleaning')),
            Select::make('form_data.sport_field_id', __('Sport field'))
                ->options($this->sport_fields_options),
            TextInput::make('form_data.start_time', __('Start of unavailability'))->type('datetime-local'),
            TextInput::make('form_data.end_time', __('End of unavailability'))->type('datetime-local'),
        ];
    }

    public function save(): void
    {
        $this->validate();

        $result = $this->is_creating
            ? SportFieldUnavailabilityService::create($this->form_data)
            : SportFieldUnavailabilityService::update($this->form_data, $this->sport_field_unavailability);

        $this->toast(...$result->toToast());
    }

    public function rules(): array
    {
        return (new SportFieldUnavailabilityRequest())->rules();
    }

    public function validationAttributes(): array
    {
        return (new SportFieldUnavailabilityRequest())->validationAttributes();
    }

    public function boot(): void
    {
        $afterCallbacks = (new SportFieldUnavailabilityRequest())->after();
        $this->withValidator(function ($validator) use ($afterCallbacks) {
            foreach ($afterCallbacks as $callback) {
                $validator->after($callback);
            }
        });
    }
}
?>

<div class="box-padding">
    <form wire:submit="save()">
        <x-form.section :section="$this->createMainSection(
            fields:$this->fields(),
            heading:$is_creating?__('Create sport field unavailability'):__('Edit sport field unavailability'),
            button_text: $is_creating?__('Create'):__('Edit')
         )"/>
    </form>

</div>
