<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GroupResource;
use App\Models\Group;
use App\Services\GroupService;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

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
     * @queryParam filter[name] string Filter by name.
     * @queryParam sort string Sort by name, created_at, etc. Example: -created_at
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     */
    public function index(Request $request)
    {
        $groups = QueryBuilder::for(Group::class)
            ->allowedFilters(['name'])
            ->allowedSorts(['name', 'created_at'])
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
     */
    public function show(Group $group)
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
     */
    public function store(Request $request)
    {
        $this->authorize('create', Group::class);

        $result = $this->groupService->store($request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new GroupResource($result->data);
    }

    /**
     * Update Group
     *
     * Update an existing group.
     *
     * @authenticated
     *
     * @urlParam group int required The ID of the group. Example: 1
     */
    public function update(Request $request, Group $group)
    {
        $this->authorize('update', $group);

        $result = $this->groupService->update($group, $request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new GroupResource($result->data);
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
    public function destroy(Group $group)
    {
        $this->authorize('delete', $group);

        $result = $this->groupService->destroy($group);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
