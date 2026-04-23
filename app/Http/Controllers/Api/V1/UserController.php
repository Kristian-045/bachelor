<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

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
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);
        $users = QueryBuilder::for(User::class)
            ->allowedFilters(['name', 'email'])
            ->get();

        return UserResource::collection($users);
    }

    /**
     * View User
     * 
     * Get details of a specific user.
     * 
     * @authenticated
     */
    public function show(User $user)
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
     */
    public function update(Request $request, User $user)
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
    public function destroy(User $user)
    {
        $result = $this->userService->destroy($user);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
