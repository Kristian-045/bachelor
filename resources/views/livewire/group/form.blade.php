<?php

use App\Models\Group;
use App\Services\GroupService;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

new class extends Component {
    use WithFileUploads, Toast;

    public ?Group $group = null;

    public ?int $id = null;
    public string $name = '';
    public ?TemporaryUploadedFile $image_url = null;
    public bool $is_public = true;
    public string $description = '';
    public string $rules = '';
    public string $contact_name = '';
    public string $contact_email = '';
    public string $contact_phone = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'image_url' => 'nullable|image|max:4096',
            'is_public' => 'boolean',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'contact_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
        ];
    }

    public function mount(?Group $group): void
    {
        if ($group && $group?->exists) {
            $this->group = $group;
            $this->id = $group->id;
            $this->name = $group->name;
            $this->is_public = $group->is_public;
            $this->description = $group->description ?? '';
            $this->rules = $group->rules ?? '';

            $this->contact_name = $group->contact_information['name'] ?? '';
            $this->contact_email = $group->contact_information['email'] ?? '';
            $this->contact_phone = $group->contact_information['phone'] ?? '';
        }
    }

    public function save(): void
    {
        $this->validate();

        $data = $this->prepareData();

        $result = $this->id
            ? GroupService::update($this->group, $data, $this->image_url)
            : GroupService::create($data, $this->image_url);

        $this->toast(...$result->toToast());
    }
    private function prepareData(): array
    {
        return [
            'name' => $this->name,
            'is_public' => $this->is_public,
            'description' => $this->description,
            'rules' => $this->rules,
            'contact_information' => [
                'name' => $this->contact_name,
                'email' => $this->contact_email,
                'phone' => $this->contact_phone,
            ],
        ];
    }
}

?>

<div class="box-padding mb-3">

    <div class="flex flex-col items-center">
        <div class="w-full max-w-[930px] mb-5">
            <flux:heading size="xl">
                @if($id)
                    {{__('Edit group')}}: {{$name}}
                @else
                    {{__('Create group')}}
                @endif
            </flux:heading>
        </div>
        <form wire:submit="save()"
              class="grid md:grid-cols-2 items-start gap-6 max-w-[930px] w-full ">
            <flux:input
                wire:model="name"
                :label="__('Name')"
                type="text"
                required
                :placeholder="__('Football club')"
            />
            <div class="flex gap-6 items-start">
                <flux:input
                    wire:model="image_url"
                    label="{{__('Image')}}"
                    type="file"
                    class="grow basis-1/2 truncate "
                />
                <flux:field
                    class="shrink min-w-[80px]">
                    <flux:label class="pb-2">{{__('Public')}}</flux:label>
                    <flux:switch wire:model="is_public"/>
                </flux:field>
            </div>

            <flux:textarea
                wire:model="description"
                :label="__('Description')"
                type="text"
                :placeholder="__('Description')"
            />
            <flux:textarea
                wire:model="rules"
                :label="__('Rules')"
                type="text"
                :placeholder="__('Rules')"
            />
            <flux:input
                wire:model="contact_name"
                :label="__('Contact person') .' - '.__('Name')"
                type="text"
                :placeholder="__('John Doe')"
            />
            <flux:input
                wire:model="contact_email"
                :label="__('Contact person') .' - '.__('Email')"
                type="text"
                :placeholder="__('name@example.com')"
            />
            <flux:input
                wire:model="contact_phone"
                :label="__('Contact person') .' - '.__('Phone number')"
                type="text"
                placeholder="+420 123 456 789"
            />

            <flux:button variant="primary" type="submit" class="w-full mt-[25px]">
                @if($id)
                    {{ __('Edit') }}
                @else
                    {{ __('Create') }}
                @endif
            </flux:button>

        </form>

    </div>
</div>
