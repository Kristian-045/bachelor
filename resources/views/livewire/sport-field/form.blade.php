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
use App\Livewire\Forms\SportFieldForm;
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


    public SportFieldForm $form_data;
    public bool $is_creating = true;
    public bool $confirm_update_modal = false;
    public array $warning_ids = [];

    public function mount(?SportField $sport_field): void
    {
        if ($sport_field && $sport_field->exists) {
            $this->sport_field = $sport_field;
            $this->form_data->fill($sport_field->toArray());
            $this->is_creating = false;
        } else {
            $this->form_data->setDefaults();
        }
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

    public function save(): void
    {
        $result = $this->is_creating
            ? $this->form_data->store()
            : $this->form_data->update($this->sport_field);

        if (!$this->is_creating && $result->isWarning()) {
            $this->warning_ids = $result->data ?? [];
            $this->confirm_update_modal = true;
            return;
        }

        $this->toast(...$result->toToast());

        if ($result->isSuccess()) {
            $this->redirect(route('sport-field.view', $result->data->id), navigate: true);
        }
    }

    public function confirmSave(): void
    {
        $result = $this->form_data->update($this->sport_field, force: true);
        $this->confirm_update_modal = false;

        $this->toast(...$result->toToast());

        if ($result->isSuccess()) {
            $this->redirect(route('sport-field.view', $result->data->id), navigate: true);
        }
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

    <x-mary-modal wire:model="confirm_update_modal" :title="__('Warning')" icon="o-exclamation-triangle">
        <div class="space-y-4">
            <p>
                {{ trans_choice('toast.sport_field_update_opening_hours_conflict', count($warning_ids), ['count' => count($warning_ids)]) }}
                @if(!$is_creating && $this->sport_field->exists && !empty($warning_ids))
                    <a href="{{ route('reservation.view-all', ['filter' => ['id' => implode(',', $warning_ids)]]) }}"
                       class="link" target="_blank">{{ __('View conflicts') }}</a>
                @endif
            </p>
            <p>

                {{ __('Are you sure you want to proceed? Conflicting reservations will be outside opening hours.') }}
            </p>
        </div>
        <x-slot:actions>
            <x-mary-button :label="__('Cancel')" @click="$wire.confirm_update_modal = false" />
            <x-mary-button :label="__('Confirm')" class="btn-error btn-soft" wire:click="confirmSave" />
        </x-slot:actions>
    </x-mary-modal>
</div>
