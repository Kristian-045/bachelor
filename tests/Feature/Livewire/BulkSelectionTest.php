<?php

use App\Data\ActionResult;
use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Guest;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use App\Models\User;
use App\Services\GuestService;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;

describe('BulkSelection - filter', function () {
    it('filters selection based on permissions during action', function () {
        // Create an admin who can manage guests
        $admin = $this->userWithPermissions('manage_guest_global');

        // Create a user who can NOT manage guests
        $user = User::factory()->create();

        // Create some guests
        $activeGuest = Guest::factory()->create();
        $trashedGuest = Guest::factory()->create(['deleted_at' => now()]);

        // AS ADMIN: Valid IDs are kept and processed
        actingAs($admin);

        Volt::test('components.table.guest-table')
            ->set('selected', [(string) $activeGuest->id, (string) $trashedGuest->id])
            // Both are valid (active can be deleted, trashed can be restored - isSelectable returns true for both for admin)
            ->assertSet('selected', [(string) $activeGuest->id, (string) $trashedGuest->id])
            ->call('bulkDelete')
            ->assertSet('selected', []); // Cleared on (partial) success

        expect($activeGuest->fresh()->trashed())->toBeTrue();

        // AS REGULAR USER: Should NOT be able to select or process either
        actingAs($user);

        $activeGuest2 = Guest::factory()->create();

        Volt::test('components.table.guest-table')
            ->set('selected', [(string) $activeGuest2->id])
            ->call('bulkDelete')
            ->assertSet('selected', []); // Invalid IDs are filtered out during action

        expect($activeGuest2->fresh()->trashed())->toBeFalse(); // Not deleted
    });
});

describe('BulkSelection - render', function () {
    it('hides checkbox for unselectable rows visually', function () {
        $admin = $this->userWithPermissions('manage_guest_global');
        $user = User::factory()->create();
        Guest::factory()->create();

        actingAs($admin);
        Volt::test('components.table.guest-table')
            ->assertDontSee('unselectable');

        actingAs($user);
        Volt::test('components.table.guest-table')
            ->assertSee('unselectable');
    });
});

describe('BulkSelection - bulkDelete', function () {
    it('performs bulk delete successfully', function () {
        $admin = $this->userWithPermissions('manage_guest_global');
        $guests = Guest::factory()->count(3)->create();
        $ids = $guests->pluck('id')->map(fn ($id) => (string) $id)->toArray();

        actingAs($admin);
        Volt::test('components.table.guest-table')
            ->set('selected', $ids)
            ->call('bulkDelete')
            ->assertSet('selected', [])
            ->assertHasNoErrors();

        foreach ($guests as $guest) {
            expect($guest->fresh()->trashed())->toBeTrue();
        }
    });

    it('handles partial success in bulk actions', function () {
        $admin = $this->userWithPermissions('manage_guest_global');

        $guest1 = Guest::factory()->create();
        $guest2 = Guest::factory()->create();

        // Mock GuestService to fail for guest2
        $this->mock(GuestService::class, function ($mock) use ($guest1, $guest2) {
            $mock->shouldReceive('destroy')
                ->withArgs(fn ($g) => $g->id === $guest1->id)
                ->andReturn(ActionResult::success('Deleted'));

            $mock->shouldReceive('destroy')
                ->withArgs(fn ($g) => $g->id === $guest2->id)
                ->andReturn(ActionResult::error('Failed to delete'));
        });

        actingAs($admin);
        Volt::test('components.table.guest-table')
            ->set('selected', [(string) $guest1->id, (string) $guest2->id])
            ->call('bulkDelete')
            ->assertSet('selected', []) // It clears selection even on partial success
            ->assertHasNoErrors()
            ->assertDispatched('toast-show');
    });

    it('handles total failure in bulk actions', function () {
        $admin = $this->userWithPermissions('manage_guest_global');
        $guest = Guest::factory()->create();

        // Mock GuestService to fail
        $this->mock(GuestService::class, function ($mock) {
            $mock->shouldReceive('destroy')
                ->andReturn(ActionResult::error('Critical error'));
        });

        actingAs($admin);
        Volt::test('components.table.guest-table')
            ->set('selected', [(string) $guest->id])
            ->call('bulkDelete')
            ->assertSet('selected', [(string) $guest->id]) // It DOES NOT clear selection on total failure
            ->assertHasNoErrors()
            ->assertDispatched('toast-show');
    });
});

describe('BulkSelection - bulkRestore', function () {
    it('performs bulk restore successfully', function () {
        $admin = $this->userWithPermissions('manage_guest_global');
        $guests = Guest::factory()->count(3)->create(['deleted_at' => now()]);
        $ids = $guests->pluck('id')->map(fn ($id) => (string) $id)->toArray();

        actingAs($admin);
        Volt::test('components.table.guest-table')
            ->set('selected', $ids)
            ->call('bulkRestore')
            ->assertSet('selected', [])
            ->assertHasNoErrors();

        foreach ($guests as $guest) {
            expect($guest->fresh()->trashed())->toBeFalse();
        }
    });
});

describe('BulkSelection - bulkDeleteWithReservations', function () {
    it('performs bulk delete with reservations successfully', function () {
        $admin = $this->userWithPermissions([
            'manage_reservation_template_global',
            'manage_unavailability_global',
        ]);
        $this->sportField = SportField::factory()->create();
        $this->group = Group::factory()->create();

        $templates = ReservationTemplate::factory()->count(2)->create([
            'sport_field_id' => $this->sportField->id,
            'reserver_id' => $this->group->id,
            'reserver_type' => Group::class,
            'type' => ReservationType::Unavailability,
        ]);

        $ids = $templates->pluck('id')->map(fn ($id) => (string) $id)->toArray();

        actingAs($admin);
        Volt::test('components.table.reservation-template-table')
            ->set('selected', $ids)
            ->assertSet('selected', $ids)
            ->call('bulkDeleteWithReservations')
            ->assertSet('selected', [])
            ->assertHasNoErrors();

        foreach ($templates as $template) {
            expect($template->fresh())->toBeNull();
        }
    });
});
