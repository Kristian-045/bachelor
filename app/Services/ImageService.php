<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ImageService
{
    public static function saveImage(array $data, $old_model, string $directory)
    {
        if (!isset($data['image']) || !($data['image'] instanceof TemporaryUploadedFile)) {
            return $old_model?->image_url ?? null;
        }
        self::deleteImage($old_model);

        return $data['image']->store($directory, 'public');
    }

    public static function deleteImage($model)
    {
        if (isset($model) && $model->image_url) {
            Storage::disk('public')->delete($model->image_url);
        }
    }
}
