<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SportFieldResource;
use App\Models\SportField;
use App\Queries\SportFieldQuery;
use App\Services\SportFieldService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Sport Fields
 *
 * APIs for managing sport fields.
 */
class SportFieldController extends Controller
{
    protected $sportFieldService;

    public function __construct(SportFieldService $sportFieldService)
    {
        $this->sportFieldService = $sportFieldService;
    }

    /**
     * List Sport Fields
     *
     * Get a list of all sport fields with optional filtering and sorting.
     *
     * @queryParam filter[name] string Filter by name.
     * @queryParam sort string Sort by name, created_at, etc. Example: -created_at
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\SportFieldResource
     * @apiResourceModel App\Models\SportField
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $sportFields = (new SportFieldQuery())
            ->query($request->all())
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return SportFieldResource::collection($sportFields);
    }

    /**
     * View Sport Field
     *
     * Get detailed information about a specific sport field.
     *
     * @urlParam sport_field int required The ID of the sport field. Example: 1
     * @apiResource App\Http\Resources\SportFieldResource
     * @apiResourceModel App\Models\SportField
     */
    public function show(SportField $sportField): SportFieldResource
    {
        return new SportFieldResource($sportField->load('unavailabilities'));
    }

    /**
     * Create Sport Field
     *
     * Create a new sport field.
     *
     * @authenticated
     * @bodyParam name string required The name of the sport field. Example: Main Court
     * @bodyParam description string optional Detailed description of the field.
     * @bodyParam capacity int optional Max capacity. Example: 20
     * @bodyParam hourly_rate number required Price per hour. Example: 25.50
     * @bodyParam min_booking_duration int required Min duration in minutes. Example: 60
     * @bodyParam max_booking_duration int required Max duration in minutes. Example: 120
     * @bodyParam image file optional Field image.
     * @bodyParam opening_hours object[] required Array of 7 objects (0=Sunday to 6=Saturday).
     * @bodyParam opening_hours.*.closed boolean required Whether closed on this day.
     * @bodyParam opening_hours.*.open string required if closed=false. Format: H:i. Example: 08:00
     * @bodyParam opening_hours.*.close string required if closed=false. Format: H:i. Example: 22:00
     * @apiResource App\Http\Resources\SportFieldResource
     * @apiResourceModel App\Models\SportField
     */
    public function store(Request $request): SportFieldResource|JsonResponse
    {
        $this->authorize('store', SportField::class);

        $result = $this->sportFieldService->store($request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new SportFieldResource($result->data);
    }

    /**
     * Update Sport Field
     *
     * Update an existing sport field.
     *
     * @authenticated
     *
     * @urlParam sport_field int required The ID of the sport field. Example: 1
     * @bodyParam name string required The name of the sport field.
     * @bodyParam description string optional Detailed description.
     * @bodyParam capacity int optional Max capacity.
     * @bodyParam hourly_rate number required Price per hour.
     * @bodyParam min_booking_duration int required Min duration in minutes.
     * @bodyParam max_booking_duration int required Max duration in minutes.
     * @bodyParam image file optional Field image.
     * @bodyParam opening_hours object[] required Array of 7 objects.
     * @apiResource App\Http\Resources\SportFieldResource
     * @apiResourceModel App\Models\SportField
     */
    public function update(Request $request, SportField $sportField): SportFieldResource|JsonResponse
    {
        $this->authorize('update', SportField::class);

        $result = $this->sportFieldService->update($request->all(), $sportField);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        if ($result->isWarning()) {
            return response()->json([
                'message' => $result->message,
                'conflicts' => $result->data,
            ], 409);
        }

        return new SportFieldResource($result->data);
    }

    /**
     * Delete Sport Field
     *
     * Delete a sport field.
     *
     * @authenticated
     *
     * @urlParam sport_field int required The ID of the sport field. Example: 1
     */
    public function destroy(SportField $sportField): JsonResponse
    {
        $this->authorize('delete', SportField::class);

        $result = $this->sportFieldService->destroy($sportField);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
