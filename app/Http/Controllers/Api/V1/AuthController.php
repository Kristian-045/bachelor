<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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
     * @bodyParam name string required The name of the user. Example: John Doe
     * @bodyParam email string required The email of the user. Example: john@example.com
     * @bodyParam password string required The password (min 8 characters). Example: secret123
     * @bodyParam password_confirmation string required Must match the password. Example: secret123
     * @bodyParam device_name string optional A name for the device being used. Example: iPhone 15
     * @response 201 {
     *  "token": "1|abcdef123456...",
     *  "user": {
     *    "id": 1,
     *    "name": "John Doe",
     *    "email": "john@example.com"
     *  }
     * }
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
            'device_name' => 'string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        $token = $user->createToken($request->device_name ?? 'api-token')->plainTextToken;

        $user->force_unmask = true;

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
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
     * @response {
     *  "token": "1|abcdef123456...",
     *  "user": {
     *    "id": 1,
     *    "name": "John Doe",
     *    "email": "john@example.com"
     *  }
     * }
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        $token = $user->createToken($request->device_name ?? 'api-token')->plainTextToken;

        $user->force_unmask = true;

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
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
     * @apiResource App\Http\Resources\UserResource
     * @apiResourceModel App\Models\User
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
     * Reset Password
     *
     * Reset the user's password using a reset token.
     *
     * @bodyParam token string required The password reset token.
     * @bodyParam email string required The user's email address. Example: user@example.com
     * @bodyParam password string required The new password. Example: new-secret
     * @bodyParam password_confirmation string required Must match the password. Example: new-secret
     * @response {
     *  "message": "Your password has been reset."
     * }
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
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

    /**
     * Verify Email
     *
     * Verify the user's email address.
     *
     * @urlParam id int required The user ID. Example: 1
     * @urlParam hash string required The verification hash.
     * @response {
     *  "message": "Email verified successfully."
     * }
     */
    public function verifyEmail(Request $request): JsonResponse
    {
        $user = User::findOrFail($request->route('id'));

        if (! hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            return response()->json(['message' => __('auth.invalid_verification_link')], 403);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => __('auth.email_already_verified')]);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return response()->json(['message' => __('auth.email_verified_successfully')]);
    }
}
