<?php

namespace App\Form\Inputs;

class SwitchInput extends BaseInput
{
    function component(): string
    {
        return 'flux:switch';
    }
}
