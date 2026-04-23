<?php

namespace App\Form\Inputs;

abstract class BaseInput
{
    protected string $name;

    protected ?string $label = null;

    protected bool $required = false;

    protected bool $readonly = false;

    protected array $attributes = [];

    protected bool $without_label = false;

    protected mixed $visible = true;

    public function getName(): string
    {
        return $this->name;
    }

    public function getTestName(): string
    {
        return str_replace('.', '-', $this->name);
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function isRequired(): bool
    {
        return $this->required;
    }

    public function isReadonly(): bool
    {
        return $this->readonly;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function getPlaceholder(): string
    {
        return $this->attributes['placeholder'] ?? '';
    }

    public function getStyle(): string
    {
        return $this->attributes['style'] ?? '';
    }

    public static function make(string $name, ?string $label = null): static
    {
        $instance = new static;
        $instance->name = $name;
        $instance->label = $label ?? $name;

        return $instance;
    }

    public function placeholder(string $placeholder): static
    {
        $this->attributes['placeholder'] = $placeholder;

        return $this;
    }

    public function required(bool $required = true): static
    {
        $this->required = $required;

        return $this;
    }

    public function optional(bool $required = false): static
    {
        $this->required = $required;

        return $this;
    }

    public function readonly(bool $readonly = true): static
    {
        $this->readonly = $readonly;

        return $this;
    }

    public function style(string $style): static
    {
        $this->attributes['style'] = $style;

        return $this;
    }

    public function withoutLabel(bool $without_label = true): static
    {
        $this->without_label = $without_label;

        return $this;
    }

    public function isWithLabel(): bool
    {
        return ! $this->without_label;
    }

    public function visible(bool|callable $condition): static
    {
        $this->visible = $condition;

        return $this;
    }

    public function isVisible(): bool
    {
        if (is_callable($this->visible)) {
            return (bool) ($this->visible)();
        }

        return (bool) $this->visible;
    }

    public function attribute(string $key, mixed $value): static
    {
        $this->attributes[$key] = $value;

        return $this;
    }

    abstract public function component(): string;
}
