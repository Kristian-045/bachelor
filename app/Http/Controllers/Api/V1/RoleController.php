<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use App\Models\Group;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Group Roles
 *
 * APIs for managing roles within a group.
 */
class RoleController extends Controller
{
    protected $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * List Roles in Group
     *
     * Get a list of all roles defined in a group.
     *
     * @urlParam group int required The ID of the group. Example: 1
     */
    public function index(Group $group): AnonymousResourceCollection
    {
        $this->authorize('view', $group);
        $roles = $group->roles()->with('permissions')->get();

        return RoleResource::collection($roles);
    }

    /**
     * Create Role
     *
     * Create a new role within a group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     */
    public function store(Request $request, Group $group): RoleResource|JsonResponse
    {
        $data = $request->all();
        $data['group_id'] = $group->id;

        $result = $this->roleService->store($data);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new RoleResource($result->data);
    }

    /**
     * Update Role
     *
     * Update an existing role in a group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     * @urlParam role int required The ID of the role. Example: 1
     */
    public function update(Request $request, Group $group, Role $role): RoleResource|JsonResponse
    {
        if ($role->group_id !== $group->id) {
            return response()->json(['message' => 'Role does not belong to this group.'], 404);
        }

        $result = $this->roleService->update($role, $request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new RoleResource($result->data);
    }

    /**
     * Delete Role
     *
     * Delete a role from a group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     * @urlParam role int required The ID of the role. Example: 1
     */
    public function destroy(Group $group, Role $role): JsonResponse
    {
        if ($role->group_id !== $group->id) {
            return response()->json(['message' => 'Role does not belong to this group.'], 404);
        }

        $result = $this->roleService->destroy($role);

        if ($result->isError() || $result->isWarning()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
