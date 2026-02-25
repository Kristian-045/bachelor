<?php

use Database\Seeders\PermissionSeeder;

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertStatus(200);
});
