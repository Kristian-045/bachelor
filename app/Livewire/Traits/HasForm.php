<?php

namespace App\Livewire\Traits;

use App\Data\FormSectionEnum;
use App\Form\FormSection;
use Illuminate\Validation\ValidationException;

trait HasForm
{
    protected function createMainSection(array $fields, string $heading, string $button_text): FormSection
    {
        return FormSection::make($fields, FormSectionEnum::Main)
            ->heading($heading)
            ->buttonText($button_text);
    }


}
