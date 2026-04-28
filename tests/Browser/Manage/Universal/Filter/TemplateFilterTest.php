<?php

use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\User;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Template Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global', 'manage_reservation_template_global']);
        auth()->login($this->admin);

        $this->template1 = ReservationTemplate::factory()->create(['title' => 'T1_']);
        $this->template2 = ReservationTemplate::factory()->create(['title' => 'T2_']);
    });

    it('integration - template filter UI updates table', function () {
        $user1 = User::factory()->create(['name' => 'User1_']);
        $user2 = User::factory()->create(['name' => 'User2_']);

        Reservation::factory()->create([
            'template_id' => $this->template1->id,
            'start_time' => now()->addDay(),
            'reserver_id' => $user1->id,
            'reserver_type' => User::class
        ]);
        Reservation::factory()->create([
            'template_id' => $this->template2->id,
            'start_time' => now()->addDays(2),
            'reserver_id' => $user2->id,
            'reserver_type' => User::class
        ]);

        $this->visit(route('reservation.manage'))
            ->assertSee('User1_')
            ->assertSee('User2_')
            ->click('@template-filter')
            ->click('T1_')
            ->click(__('Reservation management'))
            ->assertSee('User1_')
            ->assertDontSee('User2_');
    });

    it('permissions - only shows manageable templates', function () {
        $otherUser = User::factory()->create();
        ReservationTemplate::factory()->create([
            'title' => 'OTHER_T',
            'reserver_id' => $otherUser->id,
            'reserver_type' => User::class
        ]);

        // Create a user who can only manage their own templates
        $limitedUser = $this->userWithGlobalPermissions(['manage_reservation_global']);
        
        ReservationTemplate::factory()->create([
            'title' => 'OWN_T',
            'reserver_id' => $limitedUser->id,
            'reserver_type' => User::class
        ]);

        auth()->login($limitedUser);

        $this->visit(route('reservation.manage'))
            ->click('@template-filter')
            ->assertSee('OWN_T')
            ->assertDontSee('OTHER_T');
    });
});
