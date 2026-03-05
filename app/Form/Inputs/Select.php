<?php

namespace App\Form\Inputs;

use Illuminate\Support\Collection;
use function PHPUnit\Framework\isInstanceOf;

class Select extends BaseInput
{
    private string $icon = '';
    private array|Collection $options = [];
    private ?string $option_value = null;
    private ?string $option_label = null;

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

    public function option_value($option_value = null): self
    {
        $this->option_value = $option_value;
        return $this;
    }

    public function getOptionValue(): ?string
    {
        return $this->option_value ?? 'id';
    }

    public function option_label($option_label = null): self
    {
        $this->option_label = $option_label;
        return $this;
    }

    public function getOptionLabel(): ?string
    {
        return $this->option_label ?? 'name';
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
