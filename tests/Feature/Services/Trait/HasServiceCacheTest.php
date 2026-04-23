<?php

use App\Services\Traits\HasServiceCache;

beforeEach(function () {
    $this->service = new class
    {
        use HasServiceCache;

        public function getCacheContents(): array
        {
            return $this->requestCache;
        }

        public function rememberPublic(string $key, callable $callback): mixed
        {
            return $this->remember($key, $callback);
        }

        public function forgetPublic(string $key): void
        {
            $this->forget($key);
        }

        public function forgetAllPublic(): void
        {
            $this->forgetAll();
        }
    };
});

describe('HasServiceCache', function () {

    it('starts with an empty cache', function () {
        expect($this->service->getCacheContents())->toBeEmpty();
    });

    it('stores the result of the callback in cache', function () {
        $this->service->rememberPublic('test.key', fn () => 'test-value');

        expect($this->service->getCacheContents())->toHaveKey('test.key');
    });

    it('returns the value from the callback', function () {
        $result = $this->service->rememberPublic('test.key', fn () => 'test-value');

        expect($result)->toBe('test-value');
    });

    it('only calls the callback once for the same key', function () {
        $callCount = 0;

        $this->service->rememberPublic('test.key', function () use (&$callCount) {
            $callCount++;

            return 'value';
        });
        $this->service->rememberPublic('test.key', function () use (&$callCount) {
            $callCount++;

            return 'value';
        });

        expect($callCount)->toBe(1);
    });

    it('caches null values without re-invoking the callback', function () {
        $callCount = 0;

        $this->service->rememberPublic('test.key', function () use (&$callCount) {
            $callCount++;

            return null;
        });
        $result = $this->service->rememberPublic('test.key', function () use (&$callCount) {
            $callCount++;

            return 'not-null';
        });

        expect($callCount)->toBe(1)
            ->and($result)->toBeNull();
    });

    it('stores different keys independently', function () {
        $this->service->rememberPublic('key.one', fn () => 'value-one');
        $this->service->rememberPublic('key.two', fn () => 'value-two');

        expect($this->service->getCacheContents())
            ->toHaveKey('key.one')
            ->toHaveKey('key.two');
    });

    it('forgets a specific key', function () {
        $this->service->rememberPublic('key.one', fn () => 'value-one');
        $this->service->rememberPublic('key.two', fn () => 'value-two');

        $this->service->forgetPublic('key.one');

        expect($this->service->getCacheContents())
            ->not->toHaveKey('key.one')
            ->toHaveKey('key.two');
    });

    it('re-invokes the callback after a key is forgotten', function () {
        $callCount = 0;

        $this->service->rememberPublic('test.key', function () use (&$callCount) {
            $callCount++;

            return 'value';
        });
        $this->service->forgetPublic('test.key');
        $this->service->rememberPublic('test.key', function () use (&$callCount) {
            $callCount++;

            return 'value';
        });

        expect($callCount)->toBe(2);
    });

    it('forgets all cached keys at once', function () {
        $this->service->rememberPublic('key.one', fn () => 'value-one');
        $this->service->rememberPublic('key.two', fn () => 'value-two');
        $this->service->rememberPublic('key.three', fn () => 'value-three');

        $this->service->forgetAllPublic();

        expect($this->service->getCacheContents())->toBeEmpty();
    });

    it('forgetting a non-existent key does not throw', function () {
        expect(fn () => $this->service->forgetPublic('non.existent'))->not->toThrow(\Exception::class);
    });
});
