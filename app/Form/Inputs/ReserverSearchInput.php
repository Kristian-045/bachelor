<?php

namespace App\Form\Inputs;

use Illuminate\Support\Collection;

class ReserverSearchInput extends BaseInput
{
    protected array|Collection $options = [];

    public function options(array|Collection $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function getOptions(): array|Collection
    {
        return $this->options;
    }

    public function component(): string
    {
        return 'reserver-search';
    }
}
