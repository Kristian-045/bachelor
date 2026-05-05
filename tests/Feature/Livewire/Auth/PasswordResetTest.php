<?php

use App\Models\User;
use App\Notifications\Auth\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Livewire\Volt\Volt;

describe('ForgotPassword - render', function () {
    it('renders the reset password link screen', function () {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
    });
});

describe('ForgotPassword - reset', function () {
    it('allows requesting a reset password link', function () {
        Notification::fake();

        $user = User::factory()->create();

        Volt::test('auth.forgot-password')
            ->set('email', $user->email)
            ->call('sendPasswordResetLink');

        Notification::assertSentTo($user, ResetPassword::class);
    });
});

describe('ResetPassword - render', function () {
    it('renders the reset password screen', function () {
        Notification::fake();

        $user = User::factory()->create();

        Volt::test('auth.forgot-password')
            ->set('email', $user->email)
            ->call('sendPasswordResetLink');

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get(route('password.reset', $notification->token));

            $response->assertStatus(200);

            return true;
        });
    });
});

describe('ResetPassword - reset', function () {
    it('resets the password with a valid token', function () {
        Notification::fake();

        $user = User::factory()->create();

        Volt::test('auth.forgot-password')
            ->set('email', $user->email)
            ->call('sendPasswordResetLink');

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = Volt::test('auth.reset-password', ['token' => $notification->token])
                ->set('email', $user->email)
                ->set('password', 'password')
                ->set('password_confirmation', 'password')
                ->call('resetPassword');

            $response
                ->assertHasNoErrors()
                ->assertRedirect(route('login', absolute: false));

            return true;
        });
    });
});
