<?php

use App\Http\Middleware\EnsureEmailVerifiedIfEnabled;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Http\Request;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

beforeEach(function () {
    $this->settingService = app(SettingService::class);
    // Ensure we have a clean state for the setting
    Setting::query()->updateOrCreate(
        ['key' => 'email_verification_enabled'],
        ['value' => '1', 'value_type' => 'bool']
    );
    $this->settingService->forgetCache();
});

it('allows guest users through', function () {
    $request = Request::create('/test', 'GET');
    $middleware = new EnsureEmailVerifiedIfEnabled();

    $response = $middleware->handle($request, function () {
        return response('next');
    });

    expect($response->getContent())->toBe('next');
});

it('allows users with verified email through', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    actingAs($user);

    $request = Request::create('/test', 'GET');
    $request->setUserResolver(fn () => $user);
    $middleware = new EnsureEmailVerifiedIfEnabled();

    $response = $middleware->handle($request, function () {
        return response('next');
    });

    expect($response->getContent())->toBe('next');
});

it('redirects users with unverified email if setting is enabled', function () {
    $user = User::factory()->create(['email_verified_at' => null]);
    actingAs($user);

    $request = Request::create('/test', 'GET');
    $request->setUserResolver(fn () => $user);
    $middleware = new EnsureEmailVerifiedIfEnabled();

    $response = $middleware->handle($request, function () {
        return response('next');
    });

    expect($response->isRedirect(route('verification.notice')))->toBeTrue();
});

it('returns 403 for json requests with unverified email if setting is enabled', function () {
    $user = User::factory()->create(['email_verified_at' => null]);
    actingAs($user);

    $request = Request::create('/test', 'GET');
    $request->headers->set('Accept', 'application/json');
    $request->setUserResolver(fn () => $user);

    $middleware = new EnsureEmailVerifiedIfEnabled();

    try {
        $middleware->handle($request, function () {
            return response('next');
        });
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        expect($e->getStatusCode())->toBe(403);
        expect($e->getMessage())->toBe('Your email address is not verified.');
        return;
    }

    $this->fail('Expected 403 abort was not thrown');
});

it('allows users with unverified email through if setting is disabled', function () {
    // Disable setting
    Setting::query()->where('key', 'email_verification_enabled')->update(['value' => '0']);
    $this->settingService->forgetCache();

    $user = User::factory()->create(['email_verified_at' => null]);
    actingAs($user);

    $request = Request::create('/test', 'GET');
    $request->setUserResolver(fn () => $user);
    $middleware = new EnsureEmailVerifiedIfEnabled();

    $response = $middleware->handle($request, function () {
        return response('next');
    });

    expect($response->getContent())->toBe('next');
});
