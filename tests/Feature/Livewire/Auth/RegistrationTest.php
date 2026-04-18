<?php

use Livewire\Volt\Volt;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = Volt::test('auth.register')
        ->set('name', 'Test User')
        ->set('email', 'test@example.com')
        ->set('phone', '+420 123 456 789')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->set('gdpr_agreement', true)
        ->call('register');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route(config('project.home_route'), absolute: false));

    $this->assertAuthenticated();
});
