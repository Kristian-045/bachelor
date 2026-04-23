<?php

namespace App\Form\Inputs;

class TextInput extends BaseInput
{
    protected string $type = 'text';

    protected ?float $step = null;

    public function type(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function step(float $step): self
    {
        $this->step = $step;

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getStep(): ?float
    {
        return $this->step;
    }

    public function component(): string
    {
        return 'flux:input';
    }
}
