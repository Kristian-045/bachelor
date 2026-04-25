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
     * @bodyParam name string required The name of the role. Example: Administrator
     * @bodyParam description string optional The description of the role. Example: Full access to all features.
     * @bodyParam default boolean optional Whether this is the default role for new members. Example: false
     * @bodyParam permission_ids int[] optional Array of permission IDs to assign. Replaces existing permissions. Use [] to remove all; omit to keep current. Example: [1, 2, 3]
     *
     * @apiResource App\Http\Resources\RoleResource status=201
     * @apiResourceModel App\Models\Role with=permissions
     * @apiResourceAdditional message="Role created successfully."
     */
    public function store(Request $request, Group $group): RoleResource|JsonResponse
    {
        $data = $request->all();
        $data['group_id'] = $group->id;

        $result = $this->roleService->store($data);
        if ($result->isSuccess()) {
            $result->data->load('permissions');
        }

        return $result->toApiResponse(201, resource: $result->data ? new RoleResource($result->data) : null);
    }

    /**
     * Update Role
     *
     * Update an existing role in a group.
     *
     * @authenticated
     * @bodyParam name string required The name of the role. Example: Administrator
     * @bodyParam description string optional The description of the role. Example: Full access to all features.
     * @bodyParam default boolean optional Whether this is the default role for new members. Example: false
     * @bodyParam permission_ids int[] optional Array of permission IDs to assign. Replaces existing permissions. Use [] to remove all; omit to keep current. Example: [1, 2, 3]
     *
     * @apiResource App\Http\Resources\RoleResource
     * @apiResourceModel App\Models\Role with=permissions
     * @apiResourceAdditional message="Role updated successfully."
     */
    public function update(Request $request, Group $group, Role $role): RoleResource|JsonResponse
    {
        if ($role->group_id !== $group->id) {
            return response()->json(['message' => 'Role does not belong to this group.'], 404);
        }

        $result = $this->roleService->update($role, [...$request->all(), 'group_id' => $group->id]);
        if ($result->isSuccess()) {
            $result->data->load('permissions');
        }

        return $result->toApiResponse(resource: $result->data ? new RoleResource($result->data) : null);
    }

    /**
     * Delete Role
     *
     * Delete a role from a group.
     *
     * @authenticated
     *
     * @response 200 {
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
