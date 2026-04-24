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
     * @authenticated
     * @urlParam group int required The ID of the group. Example: 1
     * @queryParam filter[user_id] int Filter by user ID.
     * @queryParam sort string Sort by user.name or user.email. Example: user.name
     * @apiResourceCollection App\Http\Resources\GroupUserResource
     * @apiResourceModel App\Models\GroupUser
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
     * @urlParam group int required The ID of the group. Example: 1
     * @bodyParam user_ids int[] required Array of user IDs to add. Example: [1, 2]
     * @response {
     *  "message": "Users added to group successfully."
     * }
     */
    public function store(Request $request, Group $group): JsonResponse
    {
        $result = $this->groupUserService->attachUsers($group, $request->input('user_ids', []));

        if ($result->isError()) {
            return response()->json(['message' => $result->message, 'errors' => $result->data], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Update Member Role
     *
     * Update a member's role within the group.
     *
     * @authenticated
     * @urlParam group int required The ID of the group. Example: 1
     * @urlParam group_user int required The ID of the GroupUser record. Example: 1
     * @bodyParam role_id int required The new role ID. Example: 2
     * @response {
     *  "message": "Role updated successfully."
     * }
     */
    public function update(Request $request, Group $group, GroupUser $group_user): JsonResponse
    {
        if ($group_user->group_id !== $group->id) {
            return response()->json(['message' => 'Member does not belong to this group.'], 404);
        }

        $result = $this->groupUserService->updateRole($group_user, (int) $request->role_id);

        if ($result->isError()) {
            return response()->json(['message' => $result->message, 'errors' => $result->data], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Remove Member from Group
     *
     * Remove a member from the group.
     *
     * @authenticated
     * @urlParam group int required The ID of the group. Example: 1
     * @urlParam group_user int required The ID of the GroupUser record. Example: 1
     * @response {
     *  "message": "User removed from group successfully."
     * }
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
