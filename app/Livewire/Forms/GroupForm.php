<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Traits\HasForm;
use App\Models\Group;
use App\Services\GroupService;
use App\Services\SportFieldService;
use Livewire\Form;

class GroupForm extends Form
{
    use HasForm;

    public ?string $name = null;
    public $image = null;
    public ?string $description = null;
    public ?string $rules = null;
    public bool $is_public = true;
    public array $contact_information = [];

    public function setDefaults(): void
    {
        $this->resetErrorBag();
        $this->is_public = true;
    }

    public function store(): ActionResult
    {
        $service = app(GroupService::class);
        return remapValidationErrors(fn() => $service->store($this->all()));
    }

    public function update(Group $group): ActionResult
    {
        $service = app(GroupService::class);
        return remapValidationErrors(fn() => $service->update($group, $this->all()));
    }
}
