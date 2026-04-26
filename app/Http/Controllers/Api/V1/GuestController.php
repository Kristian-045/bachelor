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
     * @queryParam filter[id] string Filter by guest IDs (comma-separated). Example: 1,2
     * @queryParam filter[name] string Filter by name. Example: John
     * @queryParam filter[email] string Filter by email. Example: john@example.com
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
     * Update an existing guest's information. Supports partial updates; omitted fields will retain their current values.
     *
     * @authenticated
     * @bodyParam name string optional The name of the guest. Example: John Doe
     * @bodyParam email string optional The email of the guest. Example: john@example.com
     * @bodyParam phone string optional The phone number of the guest. Example: +420123456789
     * @apiResource App\Http\Resources\GuestResource
     * @apiResourceModel App\Models\Guest
     * @apiResourceAdditional message="Guest updated successfully."
     */
    public function update(Request $request, Guest $guest): GuestResource|JsonResponse
    {
        return $this->guestService->update($guest, $request->all())
            ->toApiResponse(resource: new GuestResource($guest));
    }

    /**
     * Delete Guest
     *
     * Delete a guest record.
     *
     * @authenticated
     * @response {
     *  "message": "Guest deleted successfully."
     * }
     */
    public function destroy(Guest $guest): JsonResponse
    {
        return $this->guestService->destroy($guest)->toApiResponse();
    }

    /**
     * Restore Guest
     *
     * Restore a deleted guest record.
     *
     * @authenticated
     *
     * @response {
     *  "message": "Guest restored successfully."
     * }
     */
    public function restore(Guest $guest): JsonResponse
    {
        return $this->guestService->restore($guest)->toApiResponse();
    }
}
