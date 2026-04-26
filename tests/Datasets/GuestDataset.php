<?php

dataset('guest required fields', [
    'name',
    'email',
    'phone',
    'gdpr_agreement',
]);

dataset('guest update required fields', [
    'name',
    'email',
    'phone',
]);

dataset('guest invalid values', [
    'invalid email' => [fn () => ['email' => 'not-an-email']],
    'name too long' => [fn () => ['name' => str_repeat('a', 256)]],
    'phone too long' => [fn () => ['phone' => str_repeat('1', 33)]],
    'phone too short' => [fn () => ['phone' => '12345']],
    'gdpr not accepted' => [fn () => ['gdpr_agreement' => false]],
]);
