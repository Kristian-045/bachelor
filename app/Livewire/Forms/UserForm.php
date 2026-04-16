<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Models\User;
use App\Services\GuestService;
use App\Services\UserService;
use Livewire\Form;

class UserForm extends Form
{
    public ?string $name = null;
    public ?string $email = null;
    public ?string $phone = null;

    public function setDefaults(?User $user): void
    {
        $this->resetErrorBag();

        if ($user && $user->exists) {
            $this->fill($user->toArray());
        }
    }

    public function update(User $user): ActionResult
    {
        $service = app(UserService::class);
        return remapValidationErrors(fn() => $service->update($user, $this->all()));
    }
}
