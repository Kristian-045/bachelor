<?php

use App\Models\Guest;
use App\Models\User;
use Livewire\Volt\Volt;
use function Pest\Laravel\actingAs;

it('filters selection based on permissions', function () {
    // Create an admin who can manage guests
    $admin = $this->userWithPermissions('manage_guest_global');
    
    // Create a user who can NOT manage guests (assuming no permissions by default)
    $user = User::factory()->create();

    // Create some guests
    $activeGuest = Guest::factory()->create();
    $trashedGuest = Guest::factory()->create(['deleted_at' => now()]);

    // AS ADMIN: Should be able to select both (active for delete, trashed for restore)
    actingAs($admin);
    
    Volt::test('components.table.guest-table')
        ->set('selected', [(string)$activeGuest->id, (string)$trashedGuest->id])
        ->assertSet('selected', [(string)$activeGuest->id, (string)$trashedGuest->id]);

    // AS REGULAR USER: Should NOT be able to select either
    actingAs($user);
    
    Volt::test('components.table.guest-table')
        ->set('selected', [(string)$activeGuest->id, (string)$trashedGuest->id])
        ->assertSet('selected', []);
});

it('hides checkbox for unselectable rows visually', function () {
     $admin = $this->userWithPermissions('manage_guest_global');
     $user = User::factory()->create();

     $guest = Guest::factory()->create();

     actingAs($admin);
     Volt::test('components.table.guest-table')
         ->assertDontSee('unselectable');

     actingAs($user);
     Volt::test('components.table.guest-table')
         ->assertSee('unselectable');
});
