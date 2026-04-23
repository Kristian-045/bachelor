<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class GuestForm extends Form
{
    public ?string $name = null;

    public ?string $email = null;

    public ?string $phone = null;

    public bool $gdpr_agreement = false;
}
