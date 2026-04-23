<?php

namespace App\Form\Inputs;

class CheckboxInput extends BaseInput
{
    public function component(): string
    {
        return 'flux:checkbox';
    }
}
