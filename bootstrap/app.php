<?php

use App\Http\Middleware\AuthenticateOptional;
use App\Http\Middleware\EnsureEmailVerifiedIfEnabled;
use App\Http\Middleware\ForceHttpsMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Spatie\QueryBuilder\Exceptions\InvalidFilterQuery;
use Spatie\QueryBuilder\Exceptions\InvalidSortQuery;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'verified.setting' => EnsureEmailVerifiedIfEnabled::class,
            'auth.optional' => AuthenticateOptional::class,
        ]);
        $middleware->trustProxies(at: '*');
        $middleware->append(ForceHttpsMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                $message = $e->getPrevious() instanceof ModelNotFoundException
                    ? __('errors.record_not_found')
                    : __('errors.route_not_found');

                return response()->json([
                    'message' => $message,
                ], 404);
            }
        });

        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                // If the message is the default Laravel one, use our translation key
                $message = $e->getMessage() === 'This action is unauthorized.' || empty($e->getMessage())
                    ? __('errors.unauthorized')
                    : $e->getMessage();

                return response()->json([
                    'message' => $message,
                ], 403);
            }
        });

        $exceptions->render(function (InvalidFilterQuery|InvalidSortQuery $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], 400);
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => __('auth.unauthenticated'),
                ], 401);
            }
        });

        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => __('errors.too_many_requests'),
                ], 429);
            }
        });
    })->create();
