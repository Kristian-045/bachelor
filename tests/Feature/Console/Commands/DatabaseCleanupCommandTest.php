<?php

use App\Data\SettingType;
use App\Models\Group;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

beforeEach(function () {
    // Ensure settings exist for the cleanup command
    Setting::factory()->create([
        'key' => 'cleanup_reservations_months',
        'value' => 12,
        'value_type' => SettingType::INT,
    ]);
});

describe('DatabaseCleanupCommand - handle', function () {
    it('deletes reservations older than X months', function () {
        // Reservation from 13 months ago (should be deleted)
        $oldReservation = Reservation::factory()->create([
            'start_time' => now()->subMonths(13),
            'end_time' => now()->subMonths(13)->addHour(),
        ]);

        // Reservation from 11 months ago (should stay)
        $recentReservation = Reservation::factory()->create([
            'start_time' => now()->subMonths(11),
            'end_time' => now()->subMonths(11)->addHour(),
        ]);

        Artisan::call('app:database-cleanup');

        $this->assertDatabaseMissing('reservations', ['id' => $oldReservation->id]);
        $this->assertDatabaseHas('reservations', ['id' => $recentReservation->id]);
    });

    it('respects the months setting', function () {
        // Override setting to 24 months
        Setting::where('key', 'cleanup_reservations_months')->update(['value' => 24]);

        // Reservation from 18 months ago (should now STAY because limit is 24)
        $oldReservation = Reservation::factory()->create([
            'start_time' => now()->subMonths(18),
            'end_time' => now()->subMonths(18)->addHour(),
        ]);

        Artisan::call('app:database-cleanup');

        $this->assertDatabaseHas('reservations', ['id' => $oldReservation->id]);
    });

    it('deletes guests without reservations who are older than 1 hour', function () {
        // Guest without reservations, created 2 hours ago (should be deleted)
        $oldGuestWithoutRes = Guest::factory()->create(['created_at' => now()->subHours(2)]);

        // Guest without reservations, created 10 minutes ago (should stay)
        $newGuestWithoutRes = Guest::factory()->create(['created_at' => now()->subMinutes(10)]);

        // Guest with reservation, created 2 hours ago (should stay)
        $oldGuestWithRes = Guest::factory()->create(['created_at' => now()->subHours(2)]);
        Reservation::factory()->forGuest($oldGuestWithRes)->create();

        Artisan::call('app:database-cleanup');

        $this->assertDatabaseMissing('guests', ['id' => $oldGuestWithoutRes->id]);
        $this->assertDatabaseHas('guests', ['id' => $newGuestWithoutRes->id]);
        $this->assertDatabaseHas('guests', ['id' => $oldGuestWithRes->id]);
    });

    it('prunes soft-deleted models older than 30 days only if they have no reservations', function () {
        // Trashed user older than 30 days, no reservations (should be force deleted)
        $trashedUserNoRes = User::factory()->create(['deleted_at' => now()->subDays(31)]);

        // Trashed group older than 30 days, has reservation (should stay soft-deleted)
        $trashedGroupWithRes = Group::factory()->create(['deleted_at' => now()->subDays(31)]);
        Reservation::factory()->forGroup($trashedGroupWithRes)->create();

        // Recent trashed user (should stay soft-deleted)
        $recentTrashedUser = User::factory()->create(['deleted_at' => now()->subDays(5)]);

        Artisan::call('app:database-cleanup');

        // Force deleted
        $this->assertDatabaseMissing('users', ['id' => $trashedUserNoRes->id]);

        // Remains soft-deleted
        $this->assertSoftDeleted('groups', ['id' => $trashedGroupWithRes->id]);
        $this->assertSoftDeleted('users', ['id' => $recentTrashedUser->id]);
    });
});
