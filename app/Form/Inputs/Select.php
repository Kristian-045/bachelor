<?php

namespace App\Form\Inputs;

use Illuminate\Support\Collection;

class Select extends BaseInput
{
    private string $icon = '';

    private array|Collection $options = [];

    private ?string $optionValue = null;

    private ?string $optionLabel = null;

    private array $conditional_fields = [];

    public function component(): string
    {
        return 'mary-select';
    }

    public function icon(string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function options(array|Collection $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function getOptions(): array|Collection
    {
        return $this->options;
    }

    public function optionValue($optionValue = null): self
    {
        $this->optionValue = $optionValue;

        return $this;
    }

    public function getOptionValue(): ?string
    {
        return $this->optionValue ?? 'id';
    }

    public function optionLabel($optionLabel = null): self
    {
        $this->optionLabel = $optionLabel;

        return $this;
    }

    public function getOptionLabel(): ?string
    {
        return $this->optionLabel ?? 'name';
    }

    public function conditionalFields(string $value, array $fields): self
    {
        $this->conditional_fields[$value] = $fields;

        return $this;
    }

    public function getAllConditionalFields(): array
    {
        return $this->conditional_fields;
    }
}
