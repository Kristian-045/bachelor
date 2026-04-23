<?php

namespace App\Form;

use App\Data\FormSectionEnum;
use App\Data\FormSectionLayoutEnum;

class FormSection
{
    protected ?string $heading = null;

    protected ?string $style = null;

    protected mixed $visible = true;

    protected ?string $button_text = null;

    protected ?string $layout_style = null;

    protected array $fields = [];

    protected FormSectionEnum $type;

    protected FormSectionLayoutEnum $layout = FormSectionLayoutEnum::Grid;

    public function component(): string
    {
        return 'section';
    }

    public static function make(array $fields, $type = FormSectionEnum::Default): static
    {
        $instance = new static;
        $instance->type = $type;
        $instance->fields = $fields;

        return $instance;
    }

    public function getFields(): array
    {
        return $this->fields;
    }

    public function getType(): FormSectionEnum
    {
        return $this->type;
    }

    public function getStyle(): string
    {
        return $this->style ?? '';
    }

    public function getLayout(): FormSectionLayoutEnum
    {
        return $this->layout;
    }

    public function getHeading(): ?string
    {
        return $this->heading;
    }

    public function heading(string $heading): static
    {
        $this->heading = $heading;

        return $this;
    }

    public function style(string $style): static
    {
        $this->style = $style;

        return $this;
    }

    public function layout(FormSectionLayoutEnum $layout): static
    {
        $this->layout = $layout;

        return $this;
    }

    public function layoutStyle(string $style): static
    {
        $this->layout_style = $style;

        return $this;
    }

    public function getLayoutStyle(): string
    {
        return $this->layout_style ?? '';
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

    public function buttonText(string $text): static
    {
        $this->button_text = $text;

        return $this;
    }

    public function getButtonText(): string
    {
        return $this->button_text ?? '';
    }
}
