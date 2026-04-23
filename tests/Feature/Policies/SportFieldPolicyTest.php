<?php

use App\Policies\SportFieldPolicy;

describe('SportFieldPolicy', function () {
    beforeEach(fn() => $this->policy = new SportFieldPolicy());

    it('requires manage permission for all actions', function ($action) {
        expect($this->policy)->toRequirePermissions(['manage_sport_field_global'])->forAction($action);
    })->with(['manageAny', 'create', 'store', 'update', 'delete']);
});
