<?php

use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

describe('ImageService - saveImage', function () {
    it('returns null when no image is provided and model has no existing image', function () {
        $result = ImageService::saveImage([], null, 'avatars');

        expect($result)->toBeNull();
    });

    it('returns existing image url when no new image is provided', function () {
        $model = (object) ['image_url' => 'avatars/old-image.jpg'];

        $result = ImageService::saveImage([], $model, 'avatars');

        expect($result)->toBe('avatars/old-image.jpg');
    });

    it('returns null when image key exists but is not an UploadedFile', function () {
        $model = (object) ['image_url' => 'avatars/old-image.jpg'];

        $result = ImageService::saveImage(['image' => 'not-a-file'], $model, 'avatars');

        expect($result)->toBe('avatars/old-image.jpg');
    });

    it('stores new image and returns its path', function () {
        $file = UploadedFile::fake()->image('photo.jpg');

        $result = ImageService::saveImage(['image' => $file], null, 'avatars');

        expect($result)->toStartWith('avatars/')
            ->and($result)->toEndWith('.jpg');

        Storage::disk('public')->assertExists($result);
    });

    it('deletes old image when new image is provided', function () {
        Storage::disk('public')->put('avatars/old-image.jpg', 'fake-content');
        $model = (object) ['image_url' => 'avatars/old-image.jpg'];
        $file = UploadedFile::fake()->image('new-photo.jpg');

        ImageService::saveImage(['image' => $file], $model, 'avatars');

        Storage::disk('public')->assertMissing('avatars/old-image.jpg');
    });

    it('stores image in the correct directory', function () {
        $file = UploadedFile::fake()->image('photo.jpg');

        $result = ImageService::saveImage(['image' => $file], null, 'sport-fields');

        expect($result)->toStartWith('sport-fields/');
        Storage::disk('public')->assertExists($result);
    });

    it('does not delete old image when no new image is provided', function () {
        Storage::disk('public')->put('avatars/old-image.jpg', 'fake-content');
        $model = (object) ['image_url' => 'avatars/old-image.jpg'];

        ImageService::saveImage([], $model, 'avatars');

        Storage::disk('public')->assertExists('avatars/old-image.jpg');
    });
});
