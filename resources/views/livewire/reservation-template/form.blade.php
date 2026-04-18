<?php

use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\GroupSelect;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationTemplateRequest;
use App\Livewire\Forms\ReservationTemplateForm;
use App\Livewire\Traits\HasForm;
use App\Livewire\Traits\HasReservationForm;
use App\Models\ReservationTemplate;
use App\Services\ReservationGeneratorService;
use App\Services\ReservationTemplateService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast, HasForm, HasReservationForm;

    // Mark this as a template form for HasReservationForm
    protected bool $is_template = true;

    public bool $is_creating = true;
    public bool $is_modal = false;
    public ?ReservationTemplate $reservation_template = null;
    public array $default_values = [];
    public ?string $referer = null;
    public ReservationTemplateForm $reservation_data;

    public function mount(?ReservationTemplate $reservation_template = null, array $default_values = [], bool $is_modal = false): void
    {
        if ($reservation_template && $reservation_template->exists) {
            $this->is_creating = false;
        }

        $this->is_modal = $is_modal;
        $this->default_values = $default_values;

        $this->initSharedOptions();

        $this->referer = request()->headers->get('referer');

        $this->reservation_data->setDefaults($this->options, $reservation_template, $this->default_values);

        $this->initReserver($this->reservation_data);
    }

    public function fields(): array
    {
        $sharedFields = $this->is_creating
            ? $this->getSharedReservationFields()
            : [];

        // Add template-specific fields
        $templateFields = [
            FormSection::make([
                TextInput::make('reservation_data.from_date', __('From date'))
                    ->type('date'),
                TextInput::make('reservation_data.until_date', __('Until date'))
                    ->type('date'),
                TextInput::make('reservation_data.title', __('Title')),

                FormSection::make([
                    GroupSelect::make('reservation_data.days_of_week', __('Select days of week'))
                        ->options([
                            ['value' => 1, 'label' => __('Mon')],
                            ['value' => 2, 'label' => __('Tue')],
                            ['value' => 3, 'label' => __('Wed')],
                            ['value' => 4, 'label' => __('Thu')],
                            ['value' => 5, 'label' => __('Fri')],
                            ['value' => 6, 'label' => __('Sat')],
                            ['value' => 0, 'label' => __('Sun')],
                        ])
                        ->optionValue('value')
                        ->optionLabel('label')
                        ->required(),
                ])->layout(FormSectionLayoutEnum::None)->style('md:col-span-2'),

            ])->style('md:col-span-2 border-b border-base-200 pb-6')
        ];

        return array_merge($templateFields, $sharedFields);
    }

    public function save()
    {
        $result = $this->is_creating
            ? $this->reservation_data->store()
            : $this->reservation_data->update($this->reservation_template);

        $this->toast(...$result->toToast());

        //generate reservation from template
        if ($result->data instanceof ReservationTemplate) {
            $service = app(ReservationGeneratorService::class);
            $generation_result = $service->generate($result->data);
            $this->toast(...$generation_result->toToast());
        }

        if ($result->isSuccess()) {
            if ($this->is_creating) {
                $this->reservation_data->reserver_id = null;
                $this->reservation_data->reserver_type = null;
                $this->reserver = '';
                $this->initSharedOptions();
            }

            if (!$this->is_modal || !$this->is_creating) {
                $this->redirect($this->referer ?? route('reservation-template.manage'), navigate: true);
                return;
            }
        }

        $this->dispatch('close-create-reservation-template');
        $this->dispatch('calendar-refresh');
        $this->dispatch('reservation-template-refresh');
        $this->reservation_data->setDefaults($this->options, $this->reservation_template, $this->default_values);
        $this->initReserver($this->reservation_data);
    }
}
?>

<div class="box-padding">
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading: $is_creating ? __('Create reservation template') : __('Edit reservation template'),
            button_text: $is_creating ? __('Create') : __('Edit')
        )"/>
    </form>
</div>
