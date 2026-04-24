<?php

namespace App\Livewire\Forms;

use App\Models\Guest;
use App\Services\GuestService;
use Livewire\Form;

class GuestForm extends Form
{
    public ?string $name = null;

    public ?string $email = null;

    public ?string $phone = null;

    public bool $gdpr_agreement = false;

    public function setDefaults(?Guest $guest): void
    {
        $this->resetErrorBag();

        if ($guest && $guest->exists) {
            $this->fill($guest->toArray());
        }
    }

    public function update(Guest $guest)
    {
        $service = app(GuestService::class);

        return remapValidationErrors(fn () => $service->update($guest, $this->all()));
    }
}
