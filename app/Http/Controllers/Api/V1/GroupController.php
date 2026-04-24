<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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
     * @queryParam filter[name] string Filter by name (partial match).
     * @queryParam filter[user] int Filter by member user ID.
     * @queryParam filter[is_public] boolean Filter by visibility.
     * @queryParam filter[created_at_from] date Filter by creation date (start). Example: 2025-01-01
     * @queryParam filter[created_at_to] date Filter by creation date (end). Example: 2026-12-31
     * @queryParam filter[trashed] string Filter deleted records. Allowed values: with, only. Example: with
     * @queryParam sort string Sort by name, created_at, updated_at, is_public, or users_count. Example: -created_at
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\GroupResource
     * @apiResourceModel App\Models\Group
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Group::class);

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
     * @urlParam group int required The ID of the group. Example: 1
     * @apiResource App\Http\Resources\GroupResource
     * @apiResourceModel App\Models\Group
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
     * @bodyParam description string optional The group description.
     * @bodyParam is_public boolean optional Whether the group is public. Defaults to false. Example: true
     * @bodyParam image file optional Group avatar/image. Max 4MB.
     * @bodyParam contact_information object optional Contact details.
     * @bodyParam contact_information.name string optional Contact person name.
     * @bodyParam contact_information.email string optional Contact email.
     * @bodyParam contact_information.phone string optional Contact phone number.
     * @apiResource App\Http\Resources\GroupResource
     * @apiResourceModel App\Models\Group
     */
    public function store(Request $request): GroupResource|JsonResponse
    {
        $this->authorize('create', Group::class);

        $result = $this->groupService->store($request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return (new GroupResource($result->data))
            ->additional(['message' => $result->message]);
    }

    /**
     * Update Group
     *
     * Update an existing group.
     *
     * @authenticated
     * @urlParam group int required The ID of the group. Example: 1
     * @bodyParam name string required The name of the group.
     * @bodyParam description string optional The group description.
     * @bodyParam is_public boolean optional Whether the group is public.
     * @bodyParam image file optional Group avatar/image.
     * @bodyParam contact_information object optional Contact details.
     * @apiResource App\Http\Resources\GroupResource
     * @apiResourceModel App\Models\Group
     */
    public function update(Request $request, Group $group): GroupResource|JsonResponse
    {
        $this->authorize('update', $group);

        $result = $this->groupService->update($group, $request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return (new GroupResource($result->data))
            ->additional(['message' => $result->message]);
    }

    /**
     * Delete Group
     *
     * Delete a group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     */
    public function destroy(Group $group): JsonResponse
    {
        $this->authorize('delete', $group);

        $result = $this->groupService->destroy($group);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Restore Group
     *
     * Restore a deleted group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     */
    public function restore(Group $group): JsonResponse
    {
        $result = $this->groupService->restore($group);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
