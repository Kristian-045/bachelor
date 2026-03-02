<?php

namespace Tests\Feature\Services\BaseService;

use App\Data\ActionResult;
use Config;
use Exception;
use RuntimeException;
use Symfony\Component\VarDumper\VarDumper;
use Tests\Feature\Services\BaseService\ConcreteServiceTestClass as ConcreteService;

describe('BaseService - tryAction', function () {

    it('returns a success ActionResult when the callback returns a plain value', function () {
        $result = ConcreteService::callTryAction(
            fn() => ['id' => 1],
            'toast.success',
            'toast.error',
        );

        expect($result)->toBeInstanceOf(ActionResult::class)
            ->and($result->isSuccess())->toBeTrue()
            ->and($result->status)->toBe(ActionResult::SUCCESS)
            ->and($result->data)->toBe(['id' => 1]);
    });

    it('passes through a success ActionResult returned directly by the callback', function () {
        $inner = ActionResult::success('toast.inner', 'inner-data');

        $result = ConcreteService::callTryAction(
            fn() => $inner,
            'toast.outer-success',
            'toast.outer-error',
        );

        expect($result)->toBe($inner)
            ->and($result->isSuccess())->toBeTrue()
            ->and($result->message)->toBe('toast.inner')
            ->and($result->data)->toBe('inner-data');
    });

    it('passes through an error ActionResult returned directly by the callback', function () {
        $inner = ActionResult::error('toast.inner-error');

        $result = ConcreteService::callTryAction(
            fn() => $inner,
            'toast.success',
            'toast.error',
        );

        expect($result)->toBe($inner)
            ->and($result->isError())->toBeTrue()
            ->and($result->status)->toBe(ActionResult::ERROR);
    });

    it('returns an error ActionResult with the error message when the callback throws', function () {
        $result = ConcreteService::callTryAction(
            fn() => throw new RuntimeException('something went wrong'),
            'toast.success',
            'toast.error',
        );

        expect($result)->toBeInstanceOf(ActionResult::class)
            ->and($result->isError())->toBeTrue()
            ->and($result->status)->toBe(ActionResult::ERROR)
            ->and($result->message)->toBe('toast.error');
    });

    it('uses the provided success message in the returned result', function () {
        $result = ConcreteService::callTryAction(
            fn() => null,
            'toast.my-success',
            'toast.my-error',
        );

        expect($result->isSuccess())->toBeTrue()
            ->and($result->message)->toBe('toast.my-success');
    });

    it('stores the callback return value as data on the result', function () {
        $payload = ['key' => 'value', 'count' => 42];

        $result = ConcreteService::callTryAction(
            fn() => $payload,
            'toast.success',
            'toast.error',
        );

        expect($result->data)->toBe($payload);
    });

    it('calls dd() and does not return when app.developing is true', function () {
        Config::set('app.developing', true);

        $ddWasCalled = false;

        VarDumper::setHandler(
            function () use (&$ddWasCalled) {
                $ddWasCalled = true;
                throw new Exception('dd() intercepted');
            }
        );

        try {
            ConcreteService::callTryAction(
                fn() => throw new RuntimeException('boom'),
                'toast.success',
                'toast.error',
            );
        } catch (Exception) {
            // expected — our handler throws to prevent exit()
        }

        VarDumper::setHandler(null);
        Config::set('app.developing', false);

        expect($ddWasCalled)->toBeTrue();
    });

});
