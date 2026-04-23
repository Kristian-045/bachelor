<?php

use App\Models\Reservation;
use App\Models\SportField;
use Database\Seeders\SettingSeeder;

describe('Browser test - Universal Sport Field Filter', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        $this->admin = $this->userWithPermissions(['manage_reservation_global']);
        auth()->login($this->admin);

        $this->field1 = SportField::factory()->create(['name' => 'Pool_']);
        $this->field2 = SportField::factory()->create(['name' => 'Field_']);
    });

    it('integration - sport field filter UI updates table', function () {
        Reservation::factory()->create(['sport_field_id' => $this->field1->id]);
        Reservation::factory()->create(['sport_field_id' => $this->field2->id]);

        $this->visit(route('reservation.manage'))
            ->assertSee('Pool_')
            ->assertSee('Field_')
            ->click('@sport-field-filter')
            ->click('Pool_')
            ->click(__('Reservation management'))
            ->assertSee('Pool_')
            ->assertDontSee('Field_');
    });
});
