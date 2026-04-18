<?php

namespace App\Form\Inputs;

class CheckboxInput extends BaseInput
{
    function component(): string
    {
        return 'flux:checkbox';
    }
}
