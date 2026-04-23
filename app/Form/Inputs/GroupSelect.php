<?php

namespace App\Form\Inputs;

use Illuminate\Support\Collection;

class GroupSelect extends BaseInput
{
    protected array|Collection $options = [];

    protected string $optionValue = 'value';

    protected string $optionLabel = 'label';

    public function options(array|Collection $options): self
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

    public function getOptions(): array|Collection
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
