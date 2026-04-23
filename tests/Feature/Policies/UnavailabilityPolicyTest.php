<?php

use App\Models\Reservation;
use App\Policies\UnavailabilityPolicy;

describe('UnavailabilityPolicy', function () {
    beforeEach(fn () => $this->policy = new UnavailabilityPolicy);

    it('requires manage permission', function ($action, $args = []) {
        expect($this->policy)->toRequirePermissions(['manage_unavailability_global'])->forAction($action, $args);
    })->with([
        ['store'],
        ['edit', fn () => [Reservation::factory()->unavailability()->make()]],
        ['update', fn () => [[], Reservation::factory()->unavailability()->make()]],
        ['delete', fn () => [Reservation::factory()->unavailability()->make()]],
    ]);

    it('allows view for everyone', function () {
        $res = Reservation::factory()->unavailability()->make();
        expect($this->policy)->toAllowGuest('view', [$res]);
    });
});
