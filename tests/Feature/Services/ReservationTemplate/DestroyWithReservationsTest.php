<?php

use App\Models\Group;
use App\Models\Reservation;
use App\Services\ReservationTemplateService;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

beforeEach(function () {
    $this->service = app(ReservationTemplateService::class);
    $this->sportField = makeStandardSportField();
    $this->user = $this->userWithPermissions('manage_reservation_template_group');
    $this->group = $this->user->groups()->sole();
    $this->admin = $this->userWithPermissions('manage_reservation_template_global');
    $this->template = makeTemplate([
        'reserver_type' => Group::class,
        'reserver_id' => $this->group->id,
    ]);
});

describe('ReservationTemplate - deleteWithReservations', function () {
    it('prevents unauthenticated user from deleting template with reservations', function () {
        $this->assertGuestDenied(fn () => $this->service->destroyWithReservations($this->template));

        assertDatabaseHas('reservation_templates', ['id' => $this->template->id]);
    });

    it('prevents user from deleting template belonging to another group', function () {
        $this->assertUserDenied(fn () => $this->service->destroyWithReservations($this->template));

        assertDatabaseHas('reservation_templates', ['id' => $this->template->id]);
    });

    it('deletes the template', function () {
        actingAs($this->user);

        $this->service->destroyWithReservations($this->template);

        assertDatabaseMissing('reservation_templates', ['id' => $this->template->id]);
    });

    it('deletes upcoming reservations associated with the template but keeps past ones', function () {
        actingAs($this->user);

        $upcomingReservations = Reservation::factory()->upcoming()->count(2)->create([
            'sport_field_id' => $this->sportField->id,
            'template_id' => $this->template->id,
        ]);

        $pastReservation = Reservation::factory()->past()->create([
            'sport_field_id' => $this->sportField->id,
            'template_id' => $this->template->id,
        ]);

        $this->service->destroyWithReservations($this->template);

        foreach ($upcomingReservations as $reservation) {
            assertDatabaseMissing('reservations', ['id' => $reservation->id]);
        }

        assertDatabaseHas('reservations', ['id' => $pastReservation->id]);
    });

    it('does not delete reservations belonging to other templates', function () {
        actingAs($this->admin);

        $otherTemplate = makeTemplate([
            'reserver_type' => Group::class,
            'reserver_id' => $this->group->id,
        ]);
        $otherReservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'template_id' => $otherTemplate->id,
        ]);

        $this->service->destroyWithReservations($this->template);

        assertDatabaseHas('reservations', ['id' => $otherReservation->id]);
    });

    it('rolls back if deletion fails mid transaction', function () {
        actingAs($this->user);

        $reservation = Reservation::factory()->create([
            'sport_field_id' => $this->sportField->id,
            'template_id' => $this->template->id,
        ]);

        $mock = Mockery::mock($this->template)->makePartial();
        $mock->shouldReceive('delete')->andThrow(new \Exception('DB failure'));

        $result = $this->service->destroyWithReservations($mock);

        expect($result->isSuccess())->toBeFalse();
        assertDatabaseHas('reservation_templates', ['id' => $this->template->id]);
        assertDatabaseHas('reservations', ['id' => $reservation->id]);
    });
});
