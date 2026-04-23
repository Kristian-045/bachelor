<?php

namespace App\Http\Middleware;

use App\Services\SettingService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailVerifiedIfEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->hasVerifiedEmail()) {
            $requireVerification = app(SettingService::class)->get('email_verification_enabled', true);

            if ($requireVerification === true) {
                if ($request->expectsJson()) {
                    abort(403, 'Your email address is not verified.');
                }

                return redirect()->route('verification.notice');
            }
        }

        return $next($request);
    }
}
