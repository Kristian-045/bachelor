<?php

use App\Models\Guest;
use Database\Seeders\SettingSeeder;

describe('Browser test - Guest Update', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_guest_global']);
        auth()->login($this->admin);
        $this->guest = Guest::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
            'phone' => '123456789'
        ]);
    });

    it('can update guest details', function () {
        $this->visit(route('guest.view', $this->guest))
            ->assertSee('Original Name')
            ->click('[data-test="edit-guest-button-' . $this->guest->id . '"]')
            ->assertSee(__('Edit guest'))
            ->fill('@form_data-name', 'Updated Name')
            ->fill('@form_data-email', 'updated@example.com')
            ->fill('@form_data-phone', '987654321')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.guest_updated_successfully'))
            ->assertPathIs(route('guest.view', $this->guest, absolute: false))
            ->assertSee('Updated Name')
            ->assertSee('updated@example.com')
            ->assertSee('987654321');

        expect($this->guest->refresh())
            ->name->toBe('Updated Name')
            ->email->toBe('updated@example.com')
            ->phone->toBe('987654321');
    });
});
