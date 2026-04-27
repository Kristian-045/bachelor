<?php

use App\Data\ReservationType;
use App\Models\Group;
use App\Models\ReservationTemplate;
use App\Models\User;
use App\Policies\ReservationTemplatePolicy;

describe('ReservationTemplatePolicy', function () {
    beforeEach(fn () => $this->policy = new ReservationTemplatePolicy);

    it('requires permissions for global actions', function ($action, $permissions, $args = []) {
        expect($this->policy)->toRequirePermissions($permissions)->forAction($action, $args);
    })->with([
        ['manageAny', ['manage_reservation_template_global']],
        ['create', ['manage_reservation_template_global']],
        ['store', ['manage_reservation_template_global'], [['type' => ReservationType::Normal->value]]],
        ['edit', ['manage_reservation_template_global'], fn () => [ReservationTemplate::factory()->create(['type' => ReservationType::Normal->value])]],
        ['delete', ['manage_reservation_template_global'], fn () => [ReservationTemplate::factory()->create(['type' => ReservationType::Normal->value])]],
    ]);

    it('requires permissions for group actions', function ($action, $permissions, $args) {
        expect($this->policy)->toRequirePermissions($permissions, false)->forAction($action, $args);
    })->with([
        ['manageAny', ['manage_reservation_template_group'], []],
        ['create', ['manage_reservation_template_group'], function ($u) {
            $groupId = $u?->groups?->first()?->id ?? Group::factory()->create()->id;

            return [['reserver_type' => Group::class, 'reserver_id' => $groupId]];
        }],
    ]);

    it('denies self management without global permission', function () {
        $user = User::factory()->create();
        $template = ReservationTemplate::factory()->create([
            'reserver_type' => User::class,
            'reserver_id' => $user->id,
            'type' => ReservationType::Normal->value,
        ]);

        expect($this->policy->edit($user, $template))->toBeFalse();
        expect($this->policy->delete($user, $template))->toBeFalse();

        // With global permission
        $admin = $this->userWithGlobalPermissions(['manage_reservation_template_global']);
        expect($this->policy->edit($admin, $template))->toBeTrue();
        expect($this->policy->delete($admin, $template))->toBeTrue();
    });

    it('handles complex authorization', function () {
        $group = Group::factory()->create();
        $user = $this->userWithPermissions(['manage_reservation_template_group'], $group);
        // Use Normal type as it has no extra policy delegation
        $template = ReservationTemplate::factory()->create([
            'reserver_type' => Group::class,
            'reserver_id' => $group->id,
            'type' => ReservationType::Normal->value,
        ]);

        expect($this->policy->edit($user, $template))->toBeTrue();

        $otherGroup = Group::factory()->create();
        expect($this->policy->create($user, ['reserver_type' => Group::class, 'reserver_id' => $otherGroup->id]))->toBeFalse();
    });

    it('handles template without type', function () {
        $user = $this->userWithGlobalPermissions(['manage_reservation_template_global']);
        $template = ReservationTemplate::factory()->create(['type' => ReservationType::Normal->value]);
        expect($this->policy->update($user, [], $template))->toBeTrue();
    });
});
