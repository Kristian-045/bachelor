<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use function Pest\Laravel\instance;

class ImageService
{
    public static function saveImage(array $data, $old_model, string $directory)
    {
        if (!isset($data['image']) || !($data['image'] instanceof TemporaryUploadedFile)) {
           return $old_model?->image_url ?? null;
        }

        if (isset($model) && $model->image_url) {
            Storage::disk('public')->delete($model->image_url);
        }

        return $data['image']->store($directory, 'public');
    }
}
