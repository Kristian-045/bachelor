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
     * @queryParam filter[name] string Filter by name. Example: Court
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
     * @apiResource App\Http\Resources\SportFieldResource
     * @apiResourceModel App\Models\SportField
     */
    public function show(SportField $sportField): SportFieldResource
    {
        return new SportFieldResource($sportField);
    }

    /**
     * Create Sport Field
     *
     * Create a new sport field.
     *
     * @authenticated
     * @bodyParam name string required The name of the sport field. Example: Main Court
     * @bodyParam description string optional Detailed description of the field. Example: A professional indoor tennis court.
     * @bodyParam capacity int optional Max capacity. Example: 20
     * @bodyParam hourly_rate number required Price per hour. Example: 25.50
     * @bodyParam min_booking_duration int required Min duration in minutes. Example: 60
     * @bodyParam max_booking_duration int required Max duration in minutes. Example: 120
     * @bodyParam image file optional Field image.
     * @bodyParam opening_hours object required Opening hours for each day of the week (0=Sun, 6=Sat).
     * @bodyParam opening_hours.0.closed boolean required Example: true
     * @bodyParam opening_hours.1.closed boolean required Example: false
     * @bodyParam opening_hours.1.open string required Format: H:i. Example: 08:00
     * @bodyParam opening_hours.1.close string required Format: H:i. Example: 22:00
     * @bodyParam contact_information object optional Contact details.
     * @bodyParam contact_information.name string optional Contact person name. Example: Manager
     * @bodyParam contact_information.email string optional Contact email. Example: info@sportfield.com
     * @bodyParam contact_information.phone string optional Contact phone number. Example: +420987654321
     * @apiResource App\Http\Resources\SportFieldResource status=201
     * @apiResourceModel App\Models\SportField
     * @apiResourceAdditional message="Sport field created successfully."
     */
    public function store(Request $request): SportFieldResource|JsonResponse
    {
        $this->authorize('store', SportField::class);

        $result = $this->sportFieldService->store($request->all());

        return $result->toApiResponse(201, resource: $result->data ? new SportFieldResource($result->data) : null);
    }

    /**
     * Update Sport Field
     *
     * Update an existing sport field. Supports partial updates; omitted fields will retain their current values.
     *
     * @authenticated
     *
     * @bodyParam name string optional The name of the sport field. Example: Updated Court
     * @bodyParam description string optional Detailed description. Example: Updated description of the field.
     * @bodyParam capacity int optional Max capacity. Example: 25
     * @bodyParam hourly_rate number optional Price per hour. Example: 30.00
     * @bodyParam min_booking_duration int optional Min duration in minutes. Example: 30
     * @bodyParam max_booking_duration int optional Max duration in minutes. Example: 180
     * @bodyParam image file optional Field image.
     * @bodyParam opening_hours object optional Opening hours.
     * @bodyParam opening_hours.0.closed boolean optional Example: true
     * @bodyParam opening_hours.1.closed boolean optional Example: false
     * @bodyParam opening_hours.1.open string optional Example: 07:00
     * @bodyParam opening_hours.1.close string optional Example: 23:00
     * @bodyParam contact_information object optional Contact details.
     * @bodyParam contact_information.name string optional Contact person name. Example: New Manager
     * @bodyParam contact_information.email string optional Contact email. Example: new@sportfield.com
     * @bodyParam contact_information.phone string optional Contact phone number. Example: +420987654322
     * @apiResource App\Http\Resources\SportFieldResource
     * @apiResourceModel App\Models\SportField
     * @apiResourceAdditional message="Sport field updated successfully."
     */
    public function update(Request $request, SportField $sportField): SportFieldResource|JsonResponse
    {
        $this->authorize('update', SportField::class);

        $result = $this->sportFieldService->update($request->all(), $sportField);

        return $result->toApiResponse(resource: new SportFieldResource($result->data), errorDataKey: 'conflicts');
    }

    /**
     * Delete Sport Field
     *
     * Delete a sport field.
     *
     * @authenticated
     *
     * @response {
     *  "message": "Sport field deleted successfully."
     * }
     */
    public function destroy(SportField $sportField): JsonResponse
    {
        $this->authorize('delete', SportField::class);

        $result = $this->sportFieldService->destroy($sportField);

        return $result->toApiResponse();
    }
}
