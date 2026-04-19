<?php

use App\Models\Guest;
use App\Models\Reservation;
use Illuminate\Support\Facades\Artisan;

describe('CleanupUnverifiedReservations Command', function () {
    it('deletes expired unverified guest reservations', function () {
        $guest = Guest::factory()->create();

        // Expired unverified
        $expired = Reservation::factory()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
            'verified_at' => null,
            'created_at' => now()->subMinutes(11),
        ]);

        // Recent unverified
        $recent = Reservation::factory()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
            'verified_at' => null,
            'created_at' => now()->subMinutes(5),
        ]);

        // Expired verified
        $verified = Reservation::factory()->create([
            'reserver_type' => Guest::class,
            'reserver_id' => $guest->id,
            'verified_at' => now()->subMinutes(11),
            'created_at' => now()->subMinutes(11),
        ]);

        Artisan::call('app:cleanup-unverified-reservations');

        $this->assertDatabaseMissing('reservations', ['id' => $expired->id]);
        $this->assertDatabaseHas('reservations', ['id' => $recent->id]);
        $this->assertDatabaseHas('reservations', ['id' => $verified->id]);
    });
});
