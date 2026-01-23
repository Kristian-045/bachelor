<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\FileUpload;
use App\Form\Inputs\SwitchInput;
use App\Form\Inputs\TextArea;
use App\Form\Inputs\TextInput;
use App\Http\Requests\GroupRequest;
use App\Livewire\Traits\HasForm;
use App\Models\Group;
use App\Services\GroupService;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new class extends Component {
    use WithFileUploads, Toast, HasForm;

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
        } else {
            $this->form_data['is_public'] = true;
        }
    }

    protected function rules(): array
    {
        $request = new GroupRequest();
        if (!$this->is_creating && $this->group) {
            $request->setGroupId($this->group->id);
        }
        return $request->rules();
    }

    protected function validationAttributes(): array
    {
        return (new GroupRequest())->validationAttributes();
    }

    public function save()
    {
        $this->validate();

        $data = $this->form_data;
        $data['contact_information'] = $this->contact_data;

        $result = $this->is_creating
            ? GroupService::create($data)
            : GroupService::update($this->group, $data);

        $result->redirectTo(route('group.view', $result->data->id));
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
    <form wire:submit="save">
        <x-form.section :section="$this->createMainSection(
            fields: $this->fields(),
            heading:$is_creating?__('Create group'):__('Edit group'),
            button_text: $is_creating?__('Create'):__('Edit')
        )"/>
    </form>
</div>
