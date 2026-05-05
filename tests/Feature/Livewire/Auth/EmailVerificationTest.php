<?php

use App\Models\User;
use App\Notifications\Auth\VerifyEmail;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Livewire\Volt\Volt;

describe('EmailVerification - render', function () {
    it('renders the verification screen', function () {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get(route('verification.notice'));

        $response->assertStatus(200);
    });
});

describe('EmailVerification - verify', function () {
    it('sends a verification notification', function () {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $this->actingAs($user);

        Volt::test('auth.verify-email')
            ->call('sendVerification');

        Notification::assertSentTo($user, VerifyEmail::class);
    });

    it('verifies the email', function () {
        $user = User::factory()->unverified()->create();

        Event::fake();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        Event::assertDispatched(Verified::class);

        expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
        $response->assertRedirect(route(config('project.home_route'), absolute: false));
        $response->assertSessionHas('toast-success', __('toast.email_verified'));
    });

    it('does not verify email with invalid hash', function () {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email')]
        );

        $this->actingAs($user)->get($verificationUrl);

        expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
    });

    it('redirects already verified user without firing event', function () {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        Event::fake();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $this->actingAs($user)->get($verificationUrl)
            ->assertRedirect(route(config('project.home_route'), absolute: false))
            ->assertSessionHas('toast-success', __('toast.email_verified'));

        expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
        Event::assertNotDispatched(Verified::class);
    });
});
