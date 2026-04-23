<?php

use App\Models\Group;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertSoftDeleted;

describe('Browser test - User profile', function () {

    it('can update profile', function () {
        $user = User::factory()->create();

        auth()->login($user);

        $this->visit(route('user.view', $user))
            ->click('@edit-profile-button')
            ->assertSee(__('Edit profile'))
            ->fill('@form_data-name', 'New Name')
            ->fill('@form_data-email', 'new_email@example.com')
            ->fill('@form_data-phone', '987654321')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.profile_updated_successfully'))
            ->assertPathIs(route('user.view', $user, absolute: false))
            ->assertSee('New Name')
            ->assertSee('new_email@example.com')
            ->assertSee('987654321');

        assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'email' => 'new_email@example.com',
            'phone' => '987654321',
        ]);
    });

    it('can change password', function () {
        $user = User::factory()->create();

        auth()->login($user);

        $this->visit(route('user.view', $user))
            ->click('@change-password-button')
            ->assertSee(__('Current password'))
            ->fill('@current-password', 'password')
            ->fill('@password', 'new_password123')
            ->fill('@password-confirmation', 'new_password123')
            ->click('@update-password-button')
            ->assertSee(__('Saved.'));

        expect(Hash::check('new_password123', $user->refresh()->password))->toBeTrue();
    });

    it('can deactivate user account', function () {
        $user = User::factory()->create();

        auth()->login($user);

        $this->visit(route('user.view', $user))
            ->click('@deactivate-account-button')
            ->assertSee(__('Deactivate account'))
            ->click("@confirm-deactivate-account-{$user->id}")
            ->assertSee(__('toast.user_deleted_successfully'))
            ->assertPathIs(route('home', absolute: false));

        assertSoftDeleted('users', [
            'id' => $user->id,
        ]);

        expect(auth()->check())->toBeFalse();
    });

    it('can see his reservations and groups', function () {
        $user = User::factory()->create();
        $group = Group::factory()->create();
        $role = Role::factory()->create(['group_id' => $group->id]);
        $reservation = Reservation::factory()->forUser($user)->create();
        $group->users()->attach($user, ['role_id' => $role->id]);

        auth()->login($user);

        $this->visit(route('user.view', $user))
            ->assertSee(__('User reservations'))
            ->assertSee(__('User groups'))
            ->assertSee($group->name)
            ->assertSee($reservation->sportField->name);
    });
});
