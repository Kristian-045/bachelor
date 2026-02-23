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

    protected function mapServiceErrorsToForm(callable $callback, string $prefix = 'form_data')
    {
        try {
            return $callback();
        } catch (ValidationException $e) {
            $prefixedErrors = collect($e->errors())
                ->mapWithKeys(fn($messages, $key) => ["$prefix.$key" => $messages])
                ->all();

            throw ValidationException::withMessages($prefixedErrors);
        }
    }
}
