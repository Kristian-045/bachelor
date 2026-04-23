<?php

namespace App\Form\Inputs;

class SwitchInput extends BaseInput
{
    public function component(): string
    {
        return 'flux:switch';
    }
}
