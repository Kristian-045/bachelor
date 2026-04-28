<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Queries\UserQuery;
use App\Services\UserService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group User Management
 *
 * APIs for managing users (admin and profile).
 */
class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * List Users
     *
     * Get a list of users.
     *
     * @authenticated
     * @queryParam filter[id] string Filter by user IDs (comma-separated). Example: 1,2
     * @queryParam filter[name] string Filter by name. Example: John
     * @queryParam filter[email] string Filter by email. Example: john@example.com
     * @queryParam filter[trashed] string Filter deleted records. Allowed values: with, only. Example: with
     * @queryParam include string Include related models (comma-separated). Options: groups, roles. Example: groups
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\UserResource
     * @apiResourceModel App\Models\User states=withScribeRelations
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', User::class);

        $queryInstance = new UserQuery();
        $query = $queryInstance->query($request->all());
        $query = $queryInstance->applyPermissionScope($query, 'user', null, 'id');

        $users = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return UserResource::collection($users);
    }    /**
     * View User
     *
     * Get details of a specific user.
     *
     * @authenticated
     * @apiResource App\Http\Resources\UserResource
     * @apiResourceModel App\Models\User states=withScribeRelations
     */
    public function show(User $user): UserResource
    {
        $this->authorize('view', $user);

        return new UserResource($user->loadMissing(['groups', 'roles']));
    }

    /**
     * Update User Profile
     *
     * Update an existing user's profile. Supports partial updates; omitted fields will retain their current values.
     *
     * @authenticated
     * @bodyParam name string optional The name of the user. Example: John Doe
     * @bodyParam email string optional The email of the user. Example: john@example.com
     * @bodyParam phone string optional The phone number of the user. Example: +420123456789
     * @bodyParam password string optional The new password (min 8 characters).
     * @bodyParam password_confirmation string optional Must match the password.
     * @bodyParam is_verified boolean optional Manually mark email as verified (Admin only). Example: true
     * @apiResource App\Http\Resources\UserResource
     * @apiResourceModel App\Models\User states=withScribeRelations
     * @apiResourceAdditional message="User updated successfully."
     */
    public function update(Request $request, User $user): UserResource|JsonResponse
    {
        $result = $this->userService->update($user, $request->all());
        if ($result->isSuccess()) {
            $user->load(['groups', 'roles']);
        }

        return $result->toApiResponse(resource: new UserResource($user));
    }

    /**
     * Delete User
     *
     * Delete a user account.
     *
     * @authenticated
     * @response {
     *  "message": "User deleted successfully."
     * }
     */
    public function destroy(User $user): JsonResponse
    {
        return $this->userService->destroy($user)->toApiResponse();
    }

    /**
     * Restore User
     *
     * Restore a deleted user account.
     *
     * @authenticated
     *
     * @response {
     *  "message": "User restored successfully."
     * }
     */
    public function restore(User $user): JsonResponse
    {
        return $this->userService->restore($user)->toApiResponse();
    }

    /**
     * Regenerate Calendar Token
     *
     * Regenerate the unique iCal feed token for the authenticated user.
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
     *  },
     *  "message": "Calendar token regenerated successfully."
     * }
     */
    public function regenerateCalendarToken(Request $request): UserResource|JsonResponse
    {
        $user = $request->user();
        return $this->userService->regenerateCalendarToken($user)
            ->toApiResponse(resource: new UserResource($user));
    }
}
