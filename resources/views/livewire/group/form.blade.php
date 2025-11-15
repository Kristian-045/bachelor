<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\FileUpload;
use App\Form\Inputs\SwitchInput;
use App\Form\Inputs\TextArea;
use App\Form\Inputs\TextInput;
use App\Models\Group;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new class extends Component {
    use WithFileUploads, Toast;

    public ?Group $group;
    public array $form_data = [];
    public array $contact_data = [];

    public bool $is_creating = true;

    public function mount(?Group $group): void
    {
        if ($group && $group->exists) {
            $this->form_data = $group->toArray();
            $this->contact_data = $group->contact_information;
            $this->is_creating = false;
        }
    }

    protected function rules(): array
    {
        return [
            'form_data.name' => 'required|string|max:255',
            'form_data.image' => 'nullable|image|max:4096',
            'form_data.is_public' => 'boolean',
            'form_data.description' => 'nullable|string',
            'form_data.rules' => 'nullable|string',
            'contact_data.name' => 'nullable|string|max:255',
            'contact_data.email' => 'nullable|email|max:255',
            'contact_data.phone' => 'nullable|string|max:20',
        ];
    }

    protected function validationAttributes()
    {
        return [
            //todo
        ];
    }

    public function save()
    {
        $this->validate();

        $data = $this->form_data;
        $data['contact_information'] = $this->contact_data;

        $result = $this->is_creating
            ? \App\Services\GroupService::create($data)
            : \App\Services\GroupService::update($this->group, $data);

        $this->toast(...$result->toToast());
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.name', __('Name'))
                ->placeholder('Football club')
                ->required(),
            FormSection::make([
                FileUpload::make('form_data.image', __('Image'))->style('truncate'),
                SwitchInput::make('form_data.is_public', __('Public'))
            ])->layout(FormSectionLayoutEnum::Flex),
            TextArea::make('form_data.description', __('Description'))
                ->placeholder(__('Description')),
            TextArea::make('form_data.rules', __('Rules'))
                ->placeholder(__('Rules')),
            TextInput::make('contact_data.name',
                __('Contact person') . ' - ' . __('Name'))
                ->placeholder(__('John Doe')),
            TextInput::make('contact_data.email',
                __('Contact person') . ' - ' . __('Email'))
                ->placeholder(__('name@example.com')),
            TextInput::make('contact_data.phone',
                __('Contact person') . ' - ' . __('Phone number'))
                ->placeholder('+420 123 456 789')
        ];
    }
}
?>

<div class="box-padding">

    <form wire:submit="save" class="space-y-4">
        <x-form.section :fields="$this->fields()"
                        :type="FormSectionEnum::Main"
                        :heading="$is_creating?__('Create group'):__('Edit group')"
                        :button_text="$is_creating?__('Create'):__('Edit')"
        />
    </form>
</div>
