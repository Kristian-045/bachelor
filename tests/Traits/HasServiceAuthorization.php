<?php

namespace Tests\Traits;

use App\Data\ActionResult;
use App\Models\User;
use Auth;

trait HasServiceAuthorization
{
    protected function assertGuestDenied(callable $serviceCall): void
    {
        Auth::logout();

        $result = $serviceCall();

        expect($result)->toBeInstanceOf(ActionResult::class)
            ->and($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    }

    protected function assertUserDenied(
        callable $serviceCall,
        ?User    $user = null
    ): void
    {
        $user ??= User::factory()->create();
        Auth::login($user);

        $result = $serviceCall();

        expect($result->isError())->toBeTrue()
            ->and($result->message)->toBe(__('toast.you-dont-have-permission'));
    }
}
