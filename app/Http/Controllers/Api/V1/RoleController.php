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
     * @authenticated
     * @urlParam group int required The ID of the group. Example: 1
     * @apiResourceCollection App\Http\Resources\RoleResource
     * @apiResourceModel App\Models\Role with=permissions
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
     * @urlParam group int required The ID of the group. Example: 1
     * @apiResource App\Http\Resources\RoleResource
     * @apiResourceModel App\Models\Role with=permissions
     * @response 201 {
     *  "message": "Role created successfully."
     * }
     */
    public function store(Request $request, Group $group): RoleResource|JsonResponse
    {
        $data = $request->all();
        $data['group_id'] = $group->id;

        $result = $this->roleService->store($data);

        return $result->toApiResponse(201, resource: $result->data ? new RoleResource($result->data) : null);
    }

    /**
     * Update Role
     *
     * Update an existing role in a group.
     *
     * @authenticated
     * @urlParam group int required The ID of the group. Example: 1
     * @urlParam role int required The ID of the role. Example: 1
     * @apiResource App\Http\Resources\RoleResource
     * @apiResourceModel App\Models\Role with=permissions
     */
    public function update(Request $request, Group $group, Role $role): RoleResource|JsonResponse
    {
        if ($role->group_id !== $group->id) {
            return response()->json(['message' => 'Role does not belong to this group.'], 404);
        }

        $result = $this->roleService->update($role, $request->all());

        return $result->toApiResponse(resource: $result->data ? new RoleResource($result->data) : null);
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
     * @response {
     *  "message": "Role deleted successfully."
     * }
     */
    public function destroy(Group $group, Role $role): JsonResponse
    {
        if ($role->group_id !== $group->id) {
            return response()->json(['message' => 'Role does not belong to this group.'], 404);
        }

        $result = $this->roleService->destroy($role);

        return $result->toApiResponse();
    }
}
