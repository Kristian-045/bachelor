<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ImageService
{
    public static function saveImage(array $data, $old_model, string $directory): string|null
    {
        if (!isset($data['image']) || !($data['image'] instanceof UploadedFile)) {
            return $old_model?->image_url;
        }
        self::deleteImage($old_model);

        return $data['image']->store($directory, 'public');
    }

    public static function deleteImage($model): void
    {
        if (isset($model) && $model->image_url) {
            Storage::disk('public')->delete($model->image_url);
        }
    }
}
