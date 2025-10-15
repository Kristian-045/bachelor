<?php

use App\Models\Group;
use function Livewire\Volt\{state, mount, layout, rules, usesFileUploads};

usesFileUploads();

state([
    'group' => null,
    'id' => null,
    'name' => '',
    'image_url' => null,
    'is_public' => true,
    'description' => '',
    'rules' => '',
    'contact_name' => '',
    'contact_email' => '',
    'contact_phone' => '',
]);

rules([
    'name' => 'required|string|max:255',
    'image_url' => 'nullable|image|max:4096',
    'is_public' => 'boolean',
    'description' => 'nullable|string',
    'rules' => 'nullable|string',
    'contact_name' => 'nullable|string|max:255',
    'contact_email' => 'nullable|email|max:255',
    'contact_phone' => 'nullable|string|max:20',
]);

mount(function () {
    $group = request()->route('group');
    if ($group) {
        $this->group = $group;
        foreach (['id', 'name', 'is_public', 'description', 'rules'] as $field) {
            $this->$field = $this->group->$field;
        }
        $this->contact_name = $this->group->contact_information['name'] ?? '';
        $this->contact_email = $this->group->contact_information['email'] ?? '';
        $this->contact_phone = $this->group->contact_information['phone'] ?? '';
    }
});

$save = function () {
    $this->validate();
    $data = [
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
    if ($this->image_url) {
        if ($this->id && $this->group->image_url) {
            Storage::disk('public')->delete($this->group->image_url);
        }
        $data['image_url'] = $this->image_url->store('groups', 'public');
    }
    if ($this->id) {
        $this->group->update($data);
        redirect()->route('group.view', $this->id);
    } else {
        $newGroup = Group::create($data);
        redirect()->route('group.view', $newGroup->id);
    }
};
?>

<div class="box-padding">

    <div class="flex flex-col items-center">
        <div class="w-full max-w-[930px] mb-5">
            <flux:heading size="xl">
                @if($id)
                    {{__('Edit')}} {{$name}}
                @else
                    {{__('Create')}}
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
                    <flux:label>{{__('Public')}}</flux:label>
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
