<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Volt\Volt;

describe('UserProfileUpdate - render', function () {
    it('displays the profile page', function () {
        $this->actingAs($user = User::factory()->create());

        $this->get(route('user.view', $user->id))
            ->assertOk()
            ->assertSeeText($user->name)
            ->assertSeeText($user->email)
            ->assertSeeText($user->phone);
    });
});

describe('UserProfileUpdate - update', function () {
    it('can update profile information', function () {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Volt::test('user.form', ['user' => $user])
            ->set('form_data.name', 'Test User')
            ->set('form_data.email', 'test@example.com')
            ->set('form_data.phone', '123456789')
            ->call('save');

        $response->assertHasNoErrors();

        $user->refresh();

        expect($user->name)->toEqual('Test User')
            ->and($user->email)->toEqual('test@example.com')
            ->and($user->phone)->toEqual('123456789')
            ->and($user->email_verified_at)->toBeNull();
    });

    it('does not change email verification status when email address is unchanged', function () {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Volt::test('user.form', ['user' => $user])
            ->set('form_data.name', 'Test User')
            ->set('form_data.email', $user->email)
            ->set('form_data.phone', '123456789')
            ->call('save');

        $response->assertHasNoErrors();

        expect($user->refresh()->email_verified_at)->not->toBeNull();
    });

    it('allows admin to toggle email verification status', function () {
        $admin = $this->userWithGlobalPermissions('manage_user_global');
        $user = User::factory()->unverified()->create();

        $this->actingAs($admin);

        // Verify
        Volt::test('user.form', ['user' => $user])
            ->set('form_data.is_verified', true)
            ->call('save')
            ->assertHasNoErrors();

        expect($user->refresh()->email_verified_at)->not->toBeNull();

        // Unverify
        Volt::test('user.form', ['user' => $user])
            ->set('form_data.is_verified', false)
            ->call('save')
            ->assertHasNoErrors();

        expect($user->refresh()->email_verified_at)->toBeNull();
    });

    it('allows admin to update user password', function () {
        $admin = $this->userWithGlobalPermissions('manage_user_global');
        $user = User::factory()->create([
            'password' => Hash::make('original-password'),
        ]);

        $this->actingAs($admin);

        Volt::test('user.form', ['user' => $user])
            ->set('form_data.password', 'new-secure-password')
            ->set('form_data.password_confirmation', 'new-secure-password')
            ->call('save')
            ->assertHasNoErrors();

        expect(Hash::check('new-secure-password', $user->refresh()->password))->toBeTrue();
    });

    it('does not change password when password field is empty', function () {
        $admin = $this->userWithGlobalPermissions('manage_user_global');
        $user = User::factory()->create([
            'password' => Hash::make('original-password'),
        ]);

        $this->actingAs($admin);

        Volt::test('user.form', ['user' => $user])
            ->set('form_data.password', '')
            ->set('form_data.password_confirmation', '')
            ->call('save')
            ->assertHasNoErrors();

        expect(Hash::check('original-password', $user->refresh()->password))->toBeTrue();
    });
});

describe('UserProfileUpdate - delete', function () {
    it('allows user to delete their account', function () {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = Volt::test('components.user.delete-user-btn', ['user' => $user])
            ->call('delete');

        $response
            ->assertHasNoErrors()
            ->assertRedirect('/');

        expect($user->fresh())->trashed()->toBeTrue()
            ->and(auth()->check())->toBeFalse();
    });
});
