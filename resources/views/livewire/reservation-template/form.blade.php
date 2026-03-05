<?php

use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\GroupSelect;
use App\Form\Inputs\TextInput;
use App\Http\Requests\ReservationTemplateRequest;
use App\Livewire\Traits\HasForm;
use App\Livewire\Traits\HasReservationForm;
use App\Models\ReservationTemplate;
use App\Services\ReservationTemplateService;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast, HasForm, HasReservationForm;

    // Mark this as a template form
    protected bool $is_template = true;

    public bool $is_creating = true;
    public ReservationTemplate $reservation_template;
    public ?array $default_values = null;
    public ?string $referer = null;

    public function mount(?ReservationTemplate $reservation_template = null, ?array $default_values = []): void
    {
        if ($reservation_template && $reservation_template->exists) {
            $this->reservation_template = $reservation_template;
            $this->reservation_data = $reservation_template->toArray();
            $this->is_creating = false;
        }

        //todo fix
//        if ($default_values) {
//            $this->reservation_data = array_merge($this->reservation_data, $default_values);
//        }

//        $this->setData();
    }

    public function rules(): array
    {
        return (new ReservationTemplateRequest())->rules();
    }

    public function validationAttributes(): array
    {
        return (new ReservationTemplateRequest())->validationAttributes();
    }

    public function messages(): array
    {
        return (new ReservationTemplateRequest())->messages();
    }

    public function boot(): void
    {
        $afterCallbacks = (new ReservationTemplateRequest())->after();
        $this->withValidator(function ($validator) use ($afterCallbacks) {
            foreach ($afterCallbacks as $callback) {
                $validator->after($callback);
            }
        });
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

    private function setData(): void
    {
        $this->initSharedOptions();

        $this->referer = request()->headers->get('referer');

        // Set default values for template-specific fields
        if ($this->is_creating) {
            $this->reservation_data['is_active'] ??= true;
            $this->reservation_data['days_of_week'] ??= [];
        } else {
            $this->reservation_data['from_date'] = $this->reservation_template->from_date?->format('Y-m-d');
            $this->reservation_data['until_date'] = $this->reservation_template->until_date?->format('Y-m-d');
        }
    }

    public function save()
    {
        $this->validate();

        // Add created_by for templates
        if ($this->is_creating && auth()->check()) {
            $this->reservation_data['created_by'] = auth()->id();
        }

        $result = $this->is_creating
            ? ReservationTemplateService::create($this->reservation_data)
            : ReservationTemplateService::update($this->reservation_template, $this->reservation_data);

        $this->toast(...$result->toToast());
        $this->dispatch('close-create-reservation-template');

        if ($result->data instanceof ReservationTemplate) {
            $message_from_generation = ReservationTemplateService::generate($result->data);
            $this->toast(...$message_from_generation->toToast());
            $this->dispatch('calendar-refresh');
            $this->dispatch('reservation-template-refresh');
        }

        if (!$this->is_creating) {
            return redirect($this->referer);
        }

        $this->reservation_data = [];
        if ($this->default_values !== null) {
            $this->reservation_data = array_merge($this->reservation_data, $this->default_values);
        }

        $this->setData();
    }
}
?>

<div class="box-padding">
{{--    //todo fix--}}
{{--    <form wire:submit="save">--}}
{{--        <x-form.section :section="$this->createMainSection(--}}
{{--            fields: $this->fields(),--}}
{{--            heading: $is_creating ? __('Create reservation template') : __('Edit reservation template'),--}}
{{--            button_text: $is_creating ? __('Create') : __('Edit')--}}
{{--        )"/>--}}
{{--    </form>--}}
</div>
