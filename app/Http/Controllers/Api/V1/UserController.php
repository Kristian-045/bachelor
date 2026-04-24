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
     * @queryParam filter[name] string Filter by name.
     * @queryParam filter[email] string Filter by email.
     * @queryParam filter[trashed] string Filter deleted records. Allowed values: with, only. Example: with
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\UserResource
     * @apiResourceModel App\Models\User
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
     * @apiResourceModel App\Models\User
     */
    public function show(User $user): UserResource
    {
        $this->authorize('view', $user);

        return new UserResource($user);
    }

    /**
     * Update User Profile
     *
     * Update an existing user's profile.
     *
     * @authenticated
     * @apiResource App\Http\Resources\UserResource
     * @apiResourceModel App\Models\User
     */
    public function update(Request $request, User $user): UserResource|JsonResponse
    {
        $result = $this->userService->update($user, $request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message, 'errors' => $result->data], 422);
        }

        return new UserResource($user);
    }

    /**
     * Delete User
     *
     * Delete a user account.
     *
     * @authenticated
     */
    public function destroy(User $user): JsonResponse
    {
        $result = $this->userService->destroy($user);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Restore User
     *
     * Restore a deleted user account.
     *
     * @authenticated
     *
     * @urlParam user int required The ID of the user. Example: 1
     */
    public function restore(User $user): JsonResponse
    {
        $result = $this->userService->restore($user);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
