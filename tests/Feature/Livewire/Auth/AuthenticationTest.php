<?php

use App\Models\User;
use Livewire\Volt\Volt as LivewireVolt;

describe('Login - render', function () {
    it('allows the login screen to be rendered', function () {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    });
});

describe('Login - authenticate', function () {
    it('allows users to authenticate using the login screen', function () {
        $user = User::factory()->create();

        $response = LivewireVolt::test('auth.login')
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route(config('project.home_route'), absolute: false));

        $this->assertAuthenticated();
    });

    it('does not allow users to authenticate with invalid password', function () {
        $user = User::factory()->create();

        $response = LivewireVolt::test('auth.login')
            ->set('email', $user->email)
            ->set('password', 'wrong-password')
            ->call('login');

        $response->assertHasErrors('email');

        $this->assertGuest();
    });

    it('does not allow deactivated users to authenticate', function () {
        $user = User::factory()->create([
            'deleted_at' => now(),
        ]);

        $response = LivewireVolt::test('auth.login')
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login');

        $response->assertHasErrors(['email' => __('auth.deactivated')]);

        $this->assertGuest();
    });
});

describe('Logout - logout', function () {
    it('allows users to logout', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));

        $this->assertGuest();
    });
});
