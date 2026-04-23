<?php

use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

describe('ImageService - deleteImage', function () {
    it('deletes image when model has an image url', function () {
        Storage::disk('public')->put('avatars/image.jpg', 'fake-content');
        $model = (object) ['image_url' => 'avatars/image.jpg'];

        ImageService::deleteImage($model);

        Storage::disk('public')->assertMissing('avatars/image.jpg');
    });

    it('does nothing when model is null', function () {
        expect(fn () => ImageService::deleteImage(null))->not->toThrow(\Exception::class);
    });

    it('does nothing when model has no image url', function () {
        $model = (object) ['image_url' => null];

        expect(fn () => ImageService::deleteImage($model))->not->toThrow(\Exception::class);
    });

    it('does nothing when model image url points to non existent file', function () {
        $model = (object) ['image_url' => 'avatars/non-existent.jpg'];

        expect(fn () => ImageService::deleteImage($model))->not->toThrow(\Exception::class);
    });
});
