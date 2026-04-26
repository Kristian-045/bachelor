<?php

use App\Data\ReservationType;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use App\Models\User;
use Database\Seeders\SettingSeeder;

use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Reservation Template Management Table', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);

        $this->admin = $this->userWithPermissions([
            'manage_reservation_template_global',
            'manage_capacity_reservation_global',
            'manage_unavailability_global',
        ]);
        auth()->login($this->admin);

        $this->user = User::factory()->create(['name' => 'jan_']);
        $this->field = SportField::factory()->create(['name' => 'Main Field']);

        $this->temp1 = ReservationTemplate::factory()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'sport_field_id' => $this->field->id,
            'title' => 'Template One',
            'type' => ReservationType::Normal->value,
            'created_at' => now()->subMinutes(10),
        ]);

        $this->temp2 = ReservationTemplate::factory()->create([
            'reserver_id' => $this->admin->id,
            'reserver_type' => User::class,
            'sport_field_id' => $this->field->id,
            'title' => 'Template Two',
            'type' => ReservationType::Normal->value,
            'created_at' => now(),
        ]);
    });

    it('can view a reservation template from row actions', function () {
        $this->visit(route('reservation-template.manage'))
            ->assertSee('Template One')
            ->click("@template-actions-button-{$this->temp1->id}")
            ->assertSee(__('Edit'))
            ->click("@edit-template-button-{$this->temp1->id}")
            ->assertPathIs(route('reservation-template.edit', $this->temp1->id, absolute: false));
    });

    it('can delete a reservation template from row actions', function () {
        $this->visit(route('reservation-template.manage'))
            ->assertSee('Template One')
            ->click("@template-actions-button-{$this->temp1->id}")
            ->assertSee(__('Delete'))
            ->click("@delete-template-button-{$this->temp1->id}")
            ->assertSee(__('Delete template'))
            ->click("@confirm-delete-template-{$this->temp1->id}")
            ->assertSee(__('toast.reservation_template_deleted_successfully'));

        assertDatabaseMissing('reservation_templates', ['id' => $this->temp1->id]);
    });

    it('can bulk delete reservation templates', function () {
        $this->visit(route('reservation-template.manage'))
            ->assertSee('Template One')
            ->assertSee('Template Two')
            ->check("input[value='{$this->temp1->id}']")
            ->check("input[value='{$this->temp2->id}']")
            ->assertSee(__('Selected reservation templates'))
            ->click('@bulk-delete-button')
            ->assertSee(__('Are you sure you want to delete selected templates?'))
            ->click('@confirm-bulk-delete-button')
            ->assertSee(__('Success'));

        assertDatabaseMissing('reservation_templates', ['id' => $this->temp1->id]);
        assertDatabaseMissing('reservation_templates', ['id' => $this->temp2->id]);
    });

    it('can delete a reservation template with reservations from row actions', function () {
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'title' => 'Template with Reservations',
        ]);

        Reservation::factory()->upcoming()->count(3)->create([
            'template_id' => $template->id,
            'sport_field_id' => $template->sport_field_id,
        ]);

        $this->visit(route('reservation-template.manage'))
            ->assertSee('Template with Reservations')
            ->click("@template-actions-button-{$template->id}")
            ->assertSee(__('Delete with reservations'))
            ->click("@delete-template-with-reservations-button-{$template->id}")
            ->assertSee(__('Delete template with reservations'))
            ->click("@confirm-delete-template-with-reservations-{$template->id}")
            ->assertSee(__('toast.reservation_template_deleted_successfully'));

        assertDatabaseMissing('reservation_templates', ['id' => $template->id]);
        assertDatabaseMissing('reservations', ['template_id' => $template->id]);
    });

    it('can bulk delete reservation templates with reservations', function () {
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $this->user->id,
            'reserver_type' => User::class,
            'title' => 'Bulk Template with Reservations',
        ]);

        Reservation::factory()->upcoming()->count(3)->create([
            'template_id' => $template->id,
            'sport_field_id' => $template->sport_field_id,
        ]);

        $this->visit(route('reservation-template.manage'))
            ->assertSee('Bulk Template with Reservations')
            ->check("input[value='{$template->id}']")
            ->assertSee(__('Selected reservation templates'))
            ->click('@bulk-delete-with-reservations-button')
            ->assertSee(__('Delete templates with reservations'))
            ->click('@confirm-bulk-delete-with-reservations-button')
            ->assertSee(__('Success'));

        assertDatabaseMissing('reservation_templates', ['id' => $template->id]);
        assertDatabaseMissing('reservations', ['template_id' => $template->id]);
    });
});
