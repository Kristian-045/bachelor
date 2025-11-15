<?php

namespace App\Form\Inputs;

class FileUpload extends BaseInput
{
    function component(): string
    {
        return 'file-upload';
    }
}
