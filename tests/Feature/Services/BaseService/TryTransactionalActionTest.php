<?php

namespace Tests\Feature\Services\BaseService;

use App\Data\ActionResult;
use App\Models\User;
use DB;
use RuntimeException;
use Tests\Feature\Services\BaseService\ConcreteServiceTestClass as ConcreteService;

describe('BaseService - tryTransactionalAction', function () {

    it('commits and returns a success result when the callback succeeds', function () {
        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(fn(callable $cb) => $cb());

        $result = ConcreteService::callTryTransactionalAction(
            fn() => ['saved' => true],
            'toast.success',
            'toast.error',
        );

        expect($result->isSuccess())->toBeTrue()
            ->and($result->status)->toBe(ActionResult::SUCCESS)
            ->and($result->data)->toBe(['saved' => true]);
    });

    it('uses the provided success message', function () {
        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(fn(callable $cb) => $cb());

        $result = ConcreteService::callTryTransactionalAction(
            fn() => null,
            'toast.tx-success',
            'toast.tx-error',
        );

        expect($result->message)->toBe('toast.tx-success');
    });

    it('rolls back and returns an error result when the callback throws', function () {
        DB::shouldReceive('transaction')
            ->once()
            ->andThrow(new RuntimeException('db error'));

        $result = ConcreteService::callTryTransactionalAction(
            fn() => null,
            'toast.success',
            'toast.error',
        );

        expect($result->isError())->toBeTrue()
            ->and($result->status)->toBe(ActionResult::ERROR)
            ->and($result->message)->toBe('toast.error')
            ->and($result->data)->toBeNull();
    });

    it('rolls back database changes when the callback throws', function () {
        ConcreteService::callTryTransactionalAction(
            function () {
                User::factory()->create(['name' => 'Bob']);
                throw new RuntimeException('something failed');
            },
            'toast.success',
            'toast.error',
        );

        // Bob was created inside the transaction but must not exist after rollback
        expect(User::where('name', 'Bob')->exists())->toBeFalse();
    });

    it('uses the provided error message on failure', function () {
        DB::shouldReceive('transaction')
            ->once()
            ->andThrow(new RuntimeException());

        $result = ConcreteService::callTryTransactionalAction(
            fn() => null,
            'toast.tx-success',
            'toast.tx-error',
        );

        expect($result->message)->toBe('toast.tx-error');
    });

    it('passes through a success ActionResult returned by the callback', function () {
        $inner = ActionResult::success('toast.inner', 'payload');

        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(fn(callable $cb) => $cb());

        $result = ConcreteService::callTryTransactionalAction(
            fn() => $inner,
            'toast.success',
            'toast.error',
        );

        expect($result)->toBe($inner)
            ->and($result->isSuccess())->toBeTrue()
            ->and($result->message)->toBe('toast.inner')
            ->and($result->data)->toBe('payload');
    });

    it('passes through an error ActionResult returned by the callback', function () {
        $inner = ActionResult::error('toast.inner-error');

        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(fn(callable $cb) => $cb());

        $result = ConcreteService::callTryTransactionalAction(
            fn() => $inner,
            'toast.success',
            'toast.error',
        );

        expect($result)->toBe($inner)
            ->and($result->isError())->toBeTrue();
    });

});
