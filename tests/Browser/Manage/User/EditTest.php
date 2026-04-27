<?php

use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Support\Facades\Hash;

describe('Browser test - User Update (Admin)', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_user_global']);
        auth()->login($this->admin);
        $this->user = User::factory()->create([
            'name' => 'Original User',
            'email' => 'original-user@example.com',
            'password' => Hash::make('old-password')
        ]);
    });

    it('can update another user details and password as admin', function () {
        $this->visit(route('user.view', $this->user))
            ->assertSee('Original User')
            ->click('@edit-profile-button')
            ->assertSee(__('Edit profile'))
            ->fill('@form_data-name', 'Updated User')
            ->fill('@form_data-password', 'new-secure-password')
            ->fill('@form_data-password_confirmation', 'new-secure-password')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.profile_updated_successfully'))
            ->assertPathIs(route('user.view', $this->user, absolute: false))
            ->assertSee('Updated User');

        $this->user->refresh();
        expect($this->user->name)->toBe('Updated User')
            ->and(Hash::check('new-secure-password', $this->user->password))->toBeTrue();
    });

    it('does not show password fields when user edits themselves', function () {
        auth()->login($this->admin);

        $this->visit(route('user.view', $this->admin))
            ->click('@edit-profile-button')
            ->assertSee(__('Edit profile'))
            ->assertDontSee('@form_data-password');
    });
});
