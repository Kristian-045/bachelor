<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

use Illuminate\Http\JsonResponse;

/**
 * @group Authentication
 *
 * APIs for managing authentication and user sessions.
 */
class AuthController extends Controller
{
    /**
     * Register
     *
     * Create a new user account and return a Sanctum access token.
     *
     * @apiResource App\Http\Resources\UserResource status=201
     * @apiResourceModel App\Models\User
     * @apiResourceAdditional token="1|abcdef123456..."
     */
    public function register(UserRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        $token = $user->createToken(
            $request->device_name ?? 'api-token',
            ['*'],
            now()->addMinutes(config('sanctum.expiration'))
        )->plainTextToken;

        $user->force_unmask = true;

        return response()->json([
            'token' => $token,
            'data' => new UserResource($user),
        ], 201);
    }

    /**
     * Login
     *
     * Authenticate a user and return a Sanctum access token.
     *
     * @bodyParam email string required The email of the user. Example: user@example.com
     * @bodyParam password string required The password of the user. Example: secret
     * @bodyParam device_name string optional A name for the device being used. Example: iPhone 15
     * @apiResource App\Http\Resources\UserResource
     * @apiResourceModel App\Models\User
     * @apiResourceAdditional token="1|abcdef123456..."
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        $token = $user->createToken(
            $request->device_name ?? 'api-token',
            ['*'],
            now()->addMinutes(config('sanctum.expiration'))
        )->plainTextToken;

        $user->force_unmask = true;

        return response()->json([
            'token' => $token,
            'data' => new UserResource($user),
        ]);
    }

    /**
     * Logout
     *
     * Revoke the current user's access token.
     *
     * @authenticated
     * @response {
     *  "message": "Logout successful."
     * }
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => __('auth.logout_successful')]);
    }

    /**
     * User Details
     *
     * Get the currently authenticated user's details.
     *
     * @authenticated
     * @response {
     *  "data": {
     *    "id": 15,
     *    "name": "Jan Novák",
     *    "email": "jan.novak@example.com",
     *    "phone": "+420123456789",
     *    "email_verified_at": "2026-04-28T18:12:01.000000Z",
     *    "calendar_feed_url": "http://localhost:8000/calendar/feed/secure-token.ics",
     *    "created_at": "2026-04-28T18:12:01.000000Z",
     *    "updated_at": "2026-04-28T18:12:01.000000Z"
     *  }
     * }
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /**
     * Forgot Password
     *
     * Send a password reset link to the given user.
     *
     * @bodyParam email string required The user's email address. Example: user@example.com
     * @response {
     *  "message": "We have emailed your password reset link."
     * }
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => __($status)])
            : response()->json(['message' => __($status)], 400);
    }

    /**
     * Resend Verification Email
     *
     * Resend the email verification notification if enabled in settings.
     *
     * @authenticated
     * @response {
     *  "message": "Verification link sent."
     * }
     */
    public function sendVerificationEmail(Request $request): JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return response()->json(['message' => __('auth.email_already_verified')], 400);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => __('auth.verification_link_sent')]);
    }
}
