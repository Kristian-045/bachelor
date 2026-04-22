<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use function Pest\Laravel\assertDatabaseHas;

describe('Browser test - Auth', function () {

    it('can register a new user', function () {
        $this->visit(route('register'))
            ->fill('name', 'Test User')
            ->fill('email', 'test_register@example.com')
            ->fill('phone', '123456789')
            ->fill('password', 'password123')
            ->fill('password_confirmation', 'password123')
            ->click('text=' . __('legal.i_agree_to_the'))
            ->click('@register-user-button')
            ->assertPathIs(route('verification.notice', absolute: false));

        assertDatabaseHas('users', [
            'email' => 'test_register@example.com',
            'name' => 'Test User',
        ]);

        expect(auth()->check())->toBeTrue();
    });

    it('can log in a user', function () {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->visit(route('login'))
            ->fill('email', $user->email)
            ->fill('password', 'password')
            ->click('@login-button')
            ->assertPathIs(route('reservation.my-reservation', absolute: false));

        expect(auth()->check())->toBeTrue();
    });

    it('can log out a user', function () {
        $user = User::factory()->withoutTwoFactor()->create();

        auth()->login($user);

        $this->visit(route('home'))
            ->click('@user-profile-button')
            ->click('@logout-button')
            ->assertPathIs(route('home', absolute: false))
            ->assertSee(__('Login'));

        expect(auth()->check())->toBeFalse();
    });

    it('can request a password reset link', function () {
        $user = User::factory()->withoutTwoFactor()->create();

        $this->visit(route('password.request'))
            ->fill('email', $user->email)
            ->click('@email-password-reset-link-button')
            ->assertSee(__('A reset link will be sent if the account exists.'));
    });

    it('can reset the password', function () {
        $user = User::factory()->withoutTwoFactor()->create();

        $token = Password::createToken($user);

        $this->visit(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->fill('password', 'new_password123')
            ->fill('password_confirmation', 'new_password123')
            ->click('@reset-password-button')
            ->assertPathIs(route('login', absolute: false));

        expect(Hash::check('new_password123', $user->refresh()->password))->toBeTrue();
    });

    it('redirects unverified user to verification notice', function () {
        $user = User::factory()->unverified()->withoutTwoFactor()->create();

        auth()->login($user);

        $this->visit(route('reservation.my-reservation'))
            ->assertPathIs(route('verification.notice', absolute: false));
    });

    it('can verify email using signed link', function () {
        $user = User::factory()->unverified()->withoutTwoFactor()->create();

        auth()->login($user);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
        );

        $this->visit($verificationUrl)
            ->waitForText(__('toast.email_verified'))
            ->assertPathIs(route('reservation.my-reservation', absolute: false));

        expect($user->refresh()->hasVerifiedEmail())->toBeTrue()
            ->and(auth()->check())->toBeTrue();
    });
});
