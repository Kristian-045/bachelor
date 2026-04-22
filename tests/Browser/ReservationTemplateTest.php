<?php

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\Reservation;
use App\Models\ReservationTemplate;
use App\Models\SportField;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\SettingSeeder;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

describe('Browser test - Reservation Template', function () {

    beforeEach(function () {
        $this->seed(SettingSeeder::class);
        // Fix time to a Monday (2026-04-20)
        Carbon::setTestNow(Carbon::parse('2026-04-20 10:00:00'));

        $this->user = $this->userWithPermissions([
            'manage_reservation_group',
            'manage_reservation_template_group',
        ]);
        $this->group = $this->user->groups->first();
        $this->sportField = SportField::factory()->create();

        auth()->login($this->user);
    });

    afterEach(function () {
        Carbon::setTestNow();
    });

    it('can create a reservation template', function () {
        $fromDate = now()->format('Y-m-d'); // 2026-04-20 (Monday)
        $untilDate = now()->addWeeks(2)->format('Y-m-d'); // 2026-05-04

        $this->visit(route('group.view', $this->group))
            ->click('@open-create-template-modal-button')
            ->assertSee(__('Create reservation template'))
            ->fill('@reservation_data-from_date', $fromDate)
            ->fill('@reservation_data-until_date', $untilDate)
            ->fill('@reservation_data-title', 'Weekly Training')
            ->click(__('Mon'))
            ->click(__('Wed'))
            ->select('@reservation_data-sport_field_id', (string)$this->sportField->id)
            ->select('@reservation_data-start_time', '13:00')
            ->select('@reservation_data-end_time', '14:00')
            ->click('@create-reservation-button')
            ->assertSee(__('toast.reservation_template_created_successfully'));

        assertDatabaseHas('reservation_templates', [
            'reserver_id' => $this->group->id,
            'reserver_type' => Group::class,
            'title' => 'Weekly Training',
            'sport_field_id' => $this->sportField->id,
        ]);

        $template = ReservationTemplate::where('title', 'Weekly Training')->first();
        expect($template->days_of_week)->toContain("1", "3");

        // Verify reservations were generated for Mon and Wed
        // 2026-04-20 (Mon)
        assertDatabaseHas('reservations', [
            'template_id' => $template->id,
            'start_time' => '2026-04-20 13:00:00',
        ]);
        // 2026-04-22 (Wed)
        assertDatabaseHas('reservations', [
            'template_id' => $template->id,
            'start_time' => '2026-04-22 13:00:00',
        ]);
        // 2026-04-27 (Mon)
        assertDatabaseHas('reservations', [
            'template_id' => $template->id,
            'start_time' => '2026-04-27 13:00:00',
        ]);
        // 2026-04-29 (Wed)
        assertDatabaseHas('reservations', [
            'template_id' => $template->id,
            'start_time' => '2026-04-29 13:00:00',
        ]);
        // 2026-05-04 (Mon)
        assertDatabaseHas('reservations', [
            'template_id' => $template->id,
            'start_time' => '2026-05-04 13:00:00',
        ]);

        expect(Reservation::where('template_id', $template->id)->count())->toBe(5);
    });

    it('can delete a reservation template', function () {
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $this->group->id,
            'reserver_type' => Group::class,
            'sport_field_id' => $this->sportField->id,
            'created_by' => $this->user->id,
            'title' => 'Template to Delete',
            'type' => ReservationType::Normal
        ]);

        $this->visit(route('group.view', $this->group))
            ->click('@open-manage-templates-modal-button')
            ->assertSee('Template to Delete')
            ->click("@template-actions-button-{$template->id}")
            ->click("@delete-template-button-{$template->id}")
            ->click("@confirm-delete-template-{$template->id}")
            ->assertSee(__('toast.reservation_template_deleted_successfully'));

        assertDatabaseMissing('reservation_templates', [
            'id' => $template->id,
        ]);
    });

    it('can delete a reservation template with reservations', function () {
        $template = ReservationTemplate::factory()->create([
            'reserver_id' => $this->group->id,
            'reserver_type' => Group::class,
            'sport_field_id' => $this->sportField->id,
            'created_by' => $this->user->id,
            'title' => 'Template with Reservations',
            'type' => ReservationType::Normal
        ]);

        // Create some reservations for this template
        $reservation = Reservation::factory()->create([
            'template_id' => $template->id,
            'reserver_id' => $this->group->id,
            'reserver_type' => Group::class,
            'sport_field_id' => $this->sportField->id,
        ]);

        $this->visit(route('group.view', $this->group))
            ->click('@open-manage-templates-modal-button')
            ->assertSee('Template with Reservations')
            ->click("@template-actions-button-{$template->id}")
            ->click("@delete-template-with-reservations-button-{$template->id}")
            ->click("@confirm-delete-template-with-reservations-{$template->id}")
            ->assertSee(__('toast.reservation_template_deleted_successfully'));

        assertDatabaseMissing('reservation_templates', [
            'id' => $template->id,
        ]);

        assertDatabaseMissing('reservations', [
            'id' => $reservation->id,
        ]);
    });
});
