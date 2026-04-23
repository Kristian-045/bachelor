<?php

namespace App\Form\Inputs;

class TextArea extends BaseInput
{
    public function component(): string
    {
        return 'flux:textarea';
    }
}
