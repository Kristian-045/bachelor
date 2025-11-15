<?php

namespace App\Form;

use App\Data\FormSectionEnum;

class FormSection
{
    protected ?string $heading = null;
    protected ?string $style;
    protected array $fields = [];
    protected FormSectionEnum $type;

    public function component(): string
    {
        return 'section';
    }

    public static function make(FormSectionEnum $type ,array $fields): static
    {
        $instance = new static();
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

}
