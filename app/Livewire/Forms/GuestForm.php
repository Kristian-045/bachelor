<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Services\GuestService;
use Livewire\Form;

class GuestForm extends Form
{
    use HasForm;

    public ?string $name = null;
    public ?string $email = null;
    public ?string $phone = null;

    public function store(): ActionResult
    {
        $service = app(GuestService::class);

        return $this->mapServiceErrorsToForm(
            fn() => $service->store($this->all()),
            'guest_data'
        );
    }

    public function update(Guest $guest): ActionResult
    {
        $service = app(GuestService::class);

        return $this->mapServiceErrorsToForm(
            fn() => $service->update($guest, $this->all()),
            'guest_data'
        );
    }
}
