<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GroupUserResource;
use App\Models\Group;
use App\Models\GroupUser;
use App\Queries\GroupUserQuery;
use App\Services\GroupUserService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Group Members
 * 
 * APIs for managing group members and their roles.
 */
class GroupUserController extends Controller
{
    protected $groupUserService;

    public function __construct(GroupUserService $groupUserService)
    {
        $this->groupUserService = $groupUserService;
    }

    /**
     * List Group Members
     * 
     * Get a list of all members in a group.
     * 
     * @urlParam group int required The ID of the group. Example: 1
     */
    public function index(Request $request, Group $group): AnonymousResourceCollection
    {
        $this->authorize('view', $group);
        $params = $request->all();
        $params['filter']['group_id'] = $group->id;

        $members = (new GroupUserQuery())
            ->query($params)
            ->with(['user', 'role'])
            ->get();

        return GroupUserResource::collection($members);
    }
    /**
     * Add Members to Group
     *
     * Add one or more users to a group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     *
     * @bodyParam user_ids int[] required Array of user IDs to add. Example: [1, 2]
     */
    public function store(Request $request, Group $group): JsonResponse
    {
        $request->validate(['user_ids' => 'required|array', 'user_ids.*' => 'integer|exists:users,id']);

        $result = $this->groupUserService->attachUsers($group, $request->user_ids);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Update Member Role
     *
     * Update a member's role within the group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     * @urlParam group_user int required The ID of the GroupUser record. Example: 1
     *
     * @bodyParam role_id int required The new role ID. Example: 2
     */
    public function update(Request $request, Group $group, GroupUser $group_user): JsonResponse
    {
        $request->validate(['role_id' => 'required|integer|exists:roles,id']);

        if ($group_user->group_id !== $group->id) {
            return response()->json(['message' => 'Member does not belong to this group.'], 404);
        }

        $result = $this->groupUserService->updateRole($group_user, $request->role_id);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Remove Member from Group
     *
     * Remove a member from the group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     * @urlParam group_user int required The ID of the GroupUser record. Example: 1
     */
    public function destroy(Group $group, GroupUser $group_user): JsonResponse
    {
        if ($group_user->group_id !== $group->id) {
            return response()->json(['message' => 'Member does not belong to this group.'], 404);
        }

        $result = $this->groupUserService->destroyUserGroup($group_user);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
