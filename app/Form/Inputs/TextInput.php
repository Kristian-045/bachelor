<?php

namespace App\Form\Inputs;

class TextInput extends BaseInput
{
    protected string $type = 'text';

    public function type(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function component(): string
    {
        return 'flux:input';
    }

}
