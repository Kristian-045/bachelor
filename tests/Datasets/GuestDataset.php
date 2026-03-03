<?php

dataset('guest required fields', [
    'name',
    'email',
    'phone',
]);

dataset('guest invalid values', [
    'invalid email' => [fn() => ['email' => 'not-an-email']],
    'name too long'  => [fn() => ['name' => str_repeat('a', 256)]],
    'phone too long' => [fn() => ['phone' => str_repeat('1', 21)]],
]);
