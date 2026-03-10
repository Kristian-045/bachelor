<?php

use App\Models\Group;
use App\Models\SportField;
use App\Models\User;
use App\Services\ReservationTemplateService;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\assertDatabaseHas;

beforeEach(function () {
    $this->service = app(ReservationTemplateService::class);
    $this->sportField = SportField::factory()->create([
        'opening_hours' => array_fill(0, 7, [
            'open' => '08:00',
            'close' => '22:00',
            'closed' => false,
        ]),
    ]);
    $this->user = $this->userWithPermissions('manage_reservation_template_group');
    $this->group = $this->user->groups()->sole();
    $this->admin = $this->userWithPermissions('manage_reservation_template_global');
    $this->template = makeTemplate([
        'reserver_type' => Group::class,
        'reserver_id' => $this->group->id,
    ]);
});

describe('ReservationTemplate - delete', function () {
    it('prevents unauthenticated user from deleting template', function () {
        $result = $this->service->destroy($this->template);

        expect($result->isError())->toBeTrue();
        assertDatabaseHas('reservation_templates', ['id' => $this->template->id]);
    });

    it('prevents user from deleting template belonging to another group', function () {
        $otherUser = User::factory()->create();
        actingAs($otherUser);

        $result = $this->service->destroy($this->template);

        expect($result->isError())->toBeTrue();
        assertDatabaseHas('reservation_templates', ['id' => $this->template->id]);
    });

    it('allows user to delete template belonging to their group', function () {
        actingAs($this->user);

        $result = $this->service->destroy($this->template);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('reservation_templates', ['id' => $this->template->id]);
    });

    it('allows admin to delete any template', function () {
        actingAs($this->admin);

        $result = $this->service->destroy($this->template);

        expect($result->isSuccess())->toBeTrue();
        assertDatabaseMissing('reservation_templates', ['id' => $this->template->id]);
    });
});
