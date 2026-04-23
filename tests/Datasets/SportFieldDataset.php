<?php

use Illuminate\Http\UploadedFile;

dataset('sport-field invalid values', [
    'end time before start time' => [fn () => [
        'opening_hours' => [
            'start_time' => '18:00',
            'end_time' => '08:00',
        ],
    ]],
    'max duration less than min' => [fn () => [
        'min_booking_duration' => 120,
        'max_booking_duration' => 60,
    ]],
    'negative hourly rate' => [fn () => ['hourly_rate' => -1]],
    'image too large' => [fn () => [
        'image' => UploadedFile::fake()->create('field.jpg', 5000),
    ]],
]);

dataset('sport-field required fields', [
    'name',
    'hourly_rate',
    'min_booking_duration',
    'max_booking_duration',
    'opening_hours',
]);
