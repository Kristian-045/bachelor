<?php

use Livewire\Volt\Volt;

describe('Register - render', function () {
    it('renders the registration screen', function () {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
    });
});

describe('Register - register', function () {
    it('allows new users to register', function () {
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
});
