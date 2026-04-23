<?php

use App\Models\Setting;
use App\Policies\SettingPolicy;

describe('SettingPolicy', function () {
    beforeEach(fn () => $this->policy = new SettingPolicy);

    it('requires manage permission', function ($action, $args = []) {
        expect($this->policy)->toRequirePermissions(['manage_setting_global'])->forAction($action, $args);
    })->with([
        ['viewAny'],
        ['edit', fn () => [new Setting(['key' => 'test'])]],
        ['update', ['test']],
    ]);
});
