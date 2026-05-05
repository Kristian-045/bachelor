<?php

describe('Example', function () {
    it('returns a successful response', function () {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
    });
});
