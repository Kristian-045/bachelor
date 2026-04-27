<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Models\User;
use App\Services\UserService;
use Livewire\Form;

class UserForm extends Form
{
    public ?string $name = null;

    public ?string $email = null;

    public ?string $phone = null;

    public bool $is_verified = false;

    public ?string $password = null;

    public ?string $password_confirmation = null;

    public function setDefaults(?User $user): void
    {
        $this->resetErrorBag();

        if ($user && $user->exists) {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone;
            $this->is_verified = $user->email_verified_at !== null;
        }
    }

    public function update(User $user): ActionResult
    {
        $service = app(UserService::class);

        return remapValidationErrors(fn () => $service->update($user, $this->all()));
    }
}
