<?php

namespace App\Form\Inputs;

class GroupSelect extends BaseInput
{
    protected array $options = [];
    protected string $optionValue = 'value';
    protected string $optionLabel = 'label';

    public function options(array $options): self
    {
        $this->options = $options;
        return $this;
    }

    public function optionValue(string $optionValue): self
    {
        $this->optionValue = $optionValue;
        return $this;
    }

    public function optionLabel(string $optionLabel): self
    {
        $this->optionLabel = $optionLabel;
        return $this;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function getOptionValue(): string
    {
        return $this->optionValue;
    }

    public function getOptionLabel(): string
    {
        return $this->optionLabel;
    }

    public function component(): string
    {
        return 'group-select';
    }
}
