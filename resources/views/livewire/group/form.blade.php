<?php

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;
use App\Form\FormSection;
use App\Form\Inputs\FileUpload;
use App\Form\Inputs\SwitchInput;
use App\Form\Inputs\TextArea;
use App\Form\Inputs\TextInput;
use App\Http\Requests\GroupRequest;
use App\Livewire\Forms\GroupForm;
use App\Livewire\Traits\HasForm;
use App\Models\Group;
use App\Services\GroupService;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads, HasForm;

    public ?Group $group;
    public GroupForm $form_data;

    public bool $is_creating = true;

    public function mount(?Group $group): void
    {
        if ($group && $group->exists) {
            $this->sport_field = $group;
            $this->form_data->fill($group->toArray());
            $this->is_creating = false;
        } else {
            $this->form_data->setDefaults();
        }
    }

    public function save()
    {
        $result = $this->is_creating
            ? $this->form_data->store()
            : $this->form_data->update($this->group);

        $result->dispatch();

        if ($result->isSuccess()) {
            $this->redirect(route('group.view', $result->data->id), navigate: true);
        }
    }

    public function fields(): array
    {
        return [
            TextInput::make('form_data.name', __('Name'))
                ->placeholder(__('Football club'))
                ->required(),
            FormSection::make([
                FileUpload::make('form_data.image', __('Image'))->style('truncate'),
                SwitchInput::make('form_data.is_public', __('Public'))
            ])->layout(FormSectionLayoutEnum::Flex),
            FormSection::make([
                TextArea::make('form_data.description', __('Description'))
                    ->placeholder(__('Description')),
            ])->style('md:col-span-2')->layout(FormSectionLayoutEnum::None),
            TextInput::make('form_data.contact_information.name',
                __('Contact person') . ' - ' . __('Name'))
                ->placeholder(__('John Doe')),
            TextInput::make('form_data.contact_information.email',
                __('Contact person') . ' - ' . __('Email'))
                ->placeholder(__('name@example.com')),
            TextInput::make('form_data.contact_information.phone',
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
