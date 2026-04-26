<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\GroupRequest;
use App\Http\Resources\GroupResource;
use App\Models\Group;
use App\Queries\GroupQuery;
use App\Services\GroupService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Groups
 *
 * APIs for managing groups.
 */
class GroupController extends Controller
{
    protected $groupService;

    public function __construct(GroupService $groupService)
    {
        $this->groupService = $groupService;
    }

    /**
     * List Groups
     *
     * Get a list of all groups with optional filtering and sorting.
     *
     * @queryParam filter[name] string Filter by name (partial match). Example: FC
     * @queryParam filter[user] string Filter by member user IDs (comma-separated). Example: 1,2
     * @queryParam filter[is_public] boolean Filter by visibility. Example: true
     * @queryParam filter[created_at_from] date Filter by creation date (start). Example: 2025-01-01
     * @queryParam filter[created_at_to] date Filter by creation date (end). Example: 2026-12-31
     * @queryParam filter[trashed] string Filter deleted records. Allowed values: with, only. Example: with
     * @queryParam include string Include related models (comma-separated). Options: users, roles. Example: users
     * @queryParam sort string Sort by name, created_at, updated_at, is_public, or users_count. Example: -created_at
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\GroupResource
     * @apiResourceModel App\Models\Group states=withScribeRelations
     */
    public function index(Request $request): AnonymousResourceCollection
    {

        $groups = (new GroupQuery())
            ->query($request->all())
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return GroupResource::collection($groups);
    }

    /**
     * View Group
     *
     * Get detailed information about a specific group.
     *
     * @apiResource App\Http\Resources\GroupResource
     * @apiResourceModel App\Models\Group states=withScribeRelations
     */
    public function show(Group $group): GroupResource
    {
        $this->authorize('view', $group);

        return new GroupResource($group->load(['users', 'roles']));
    }

    /**
     * Create Group
     *
     * Create a new group.
     *
     * @authenticated
     * @bodyParam name string required The name of the group. Example: FC Barcelona
     * @bodyParam description string optional The group description. Example: Professional football club.
     * @bodyParam is_public boolean optional Whether the group is public. Defaults to false. Example: true
     * @bodyParam image file optional Group avatar/image. Max 4MB.
     * @bodyParam contact_information object optional Contact details.
     * @bodyParam contact_information.name string optional Contact person name. Example: John Doe
     * @bodyParam contact_information.email string optional Contact email. Example: john@example.com
     * @bodyParam contact_information.phone string optional Contact phone number. Example: +420123456789
     * @apiResource App\Http\Resources\GroupResource status=201
     * @apiResourceModel App\Models\Group states=withScribeRelations
     * @apiResourceAdditional message="Group created successfully."
     */
    public function store(Request $request): GroupResource|JsonResponse
    {
        $result = $this->groupService->store($request->all());
        if ($result->isSuccess()) {
            $result->data->load(['users', 'roles']);
        }

        return $result->toApiResponse(201, resource: $result->data ? new GroupResource($result->data) : null);
    }

    /**
     * Update Group
     *
     * Update an existing group. Supports partial updates; omitted fields will retain their current values.
     *
     * @authenticated
     * @bodyParam name string optional The name of the group. Example: FC Barcelona Updated
     * @bodyParam description string optional The group description. Example: Updated description.
     * @bodyParam is_public boolean optional Whether the group is public. Example: false
     * @bodyParam image file optional Group avatar/image.
     * @bodyParam contact_information object optional Contact details.
     * @bodyParam contact_information.name string optional Contact person name. Example: Jane Doe
     * @bodyParam contact_information.email string optional Contact email. Example: jane@example.com
     * @bodyParam contact_information.phone string optional Contact phone number. Example: +420987654321
     * @apiResource App\Http\Resources\GroupResource
     * @apiResourceModel App\Models\Group states=withScribeRelations
     * @apiResourceAdditional message="Group updated successfully."
     */
    public function update(Request $request, Group $group): GroupResource|JsonResponse
    {
        $result = $this->groupService->update($group, $request->all());
        if ($result->isSuccess()) {
            $result->data->load(['users', 'roles']);
        }

        return $result->toApiResponse(resource: $result->data ? new GroupResource($result->data) : null);
    }

    /**
     * Delete Group
     *
     * Delete a group.
     *
     * @authenticated
     *
     * @response {
     *  "message": "Group deleted successfully."
     * }
     */
    public function destroy(Group $group): JsonResponse
    {
        return $this->groupService->destroy($group)->toApiResponse();
    }

    /**
     * Restore Group
     *
     * Restore a deleted group.
     *
     * @authenticated
     *
     * @response {
     *  "message": "Group restored successfully."
     * }
     */
    public function restore(Group $group): JsonResponse
    {
        return $this->groupService->restore($group)->toApiResponse();
    }
}
