<?php

namespace App\Form\Inputs;

class FileUpload extends BaseInput
{
    public function component(): string
    {
        return 'file-upload';
    }
}
