<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GuestResource;
use App\Models\Guest;
use App\Queries\GuestQuery;
use App\Services\GuestService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Guest Management
 * 
 * APIs for managing guests.
 */
class GuestController extends Controller
{
    protected $guestService;

    public function __construct(GuestService $guestService)
    {
        $this->guestService = $guestService;
    }

    /**
     * List Guests
     *
     * Get a list of guests.
     *
     * @authenticated
     * @queryParam filter[name] string Filter by name.
     * @queryParam filter[email] string Filter by email.
     * @queryParam filter[trashed] string Filter deleted records. Allowed values: with, only. Example: with
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\GuestResource
     * @apiResourceModel App\Models\Guest
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Guest::class);
        
        $queryInstance = new GuestQuery();
        $query = $queryInstance->query($request->all());
        $query = $queryInstance->applyPermissionScope($query, 'guest', null, 'id');

        $guests = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return GuestResource::collection($guests);
    }    /**
     * View Guest
     *
     * Get details of a specific guest.
     *
     * @authenticated
     * @apiResource App\Http\Resources\GuestResource
     * @apiResourceModel App\Models\Guest
     */
    public function show(Guest $guest): GuestResource
    {
        $this->authorize('view', $guest);

        return new GuestResource($guest);
    }

    /**
     * Update Guest
     *
     * Update an existing guest's information.
     *
     * @authenticated
     * @apiResource App\Http\Resources\GuestResource
     * @apiResourceModel App\Models\Guest
     */
    public function update(Request $request, Guest $guest): GuestResource|JsonResponse
    {
        $result = $this->guestService->update($guest, $request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message, 'errors' => $result->data], 422);
        }

        return new GuestResource($guest);
    }

    /**
     * Delete Guest
     *
     * Delete a guest record.
     *
     * @authenticated
     */
    public function destroy(Guest $guest): JsonResponse
    {
        $result = $this->guestService->destroy($guest);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }

    /**
     * Restore Guest
     *
     * Restore a deleted guest record.
     *
     * @authenticated
     *
     * @urlParam guest int required The ID of the guest. Example: 1
     */
    public function restore(Guest $guest): JsonResponse
    {
        $result = $this->guestService->restore($guest);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
