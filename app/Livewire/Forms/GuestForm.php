<?php

namespace App\Livewire\Forms;

use App\Data\ActionResult;
use App\Livewire\Traits\HasForm;
use App\Models\Guest;
use App\Services\GuestService;
use Livewire\Form;

class GuestForm extends Form
{

    public ?string $name = null;
    public ?string $email = null;
    public ?string $phone = null;
    public bool $gdpr_agreement = false;

}
