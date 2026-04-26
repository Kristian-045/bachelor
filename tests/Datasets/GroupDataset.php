<?php

use Illuminate\Http\UploadedFile;

dataset('group invalid values', [
    'invalid email in contact information' => [fn () => [
        'contact_information' => [
            'email' => 'not-a-valid-email',
        ],
    ]],
    'contact phone too long' => [fn () => [
        'contact_information' => [
            'phone' => str_repeat('1', 33),
        ],
    ]],
    'contact phone too short' => [fn () => [
        'contact_information' => [
            'phone' => '12345',
        ],
    ]],
    'image too large' => [fn () => [
        'image' => UploadedFile::fake()->create('group.jpg', 5000),
    ]],
]);

dataset('group required fields', [
    'name',
]);
