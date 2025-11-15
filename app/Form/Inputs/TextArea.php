<?php

namespace App\Form\Inputs;

class TextArea extends BaseInput
{
    function component(): string
    {
        return 'flux:textarea';
    }
}
