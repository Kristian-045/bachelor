<?php

dataset('user invalid values', [
    'invalid email' => [fn () => ['email' => 'not-an-email']],
    'email not lowercase' => [fn () => ['email' => 'UPPER@EXAMPLE.COM']],
    'used email' => [fn () => ['email' => 'user@example.com']],
]);
