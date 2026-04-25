<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationTemplateResource;
use App\Models\ReservationTemplate;
use App\Queries\ReservationTemplateQuery;
use App\Services\ReservationTemplateService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Reservation Templates
 * 
 * APIs for managing recurring/template reservations.
 */
class ReservationTemplateController extends Controller
{
    protected $templateService;

    public function __construct(ReservationTemplateService $templateService)
    {
        $this->templateService = $templateService;
    }

    /**
     * List Reservation Templates
     *
     * Get a list of reservation templates.
     *
     * @authenticated
     * @queryParam filter[sport_fields] string Filter by sport field IDs (comma-separated). Example: 1,2
     * @queryParam filter[reservers] string Filter by reservers (Type:ID comma-separated). Example: User:1,Group:5
     * @queryParam filter[from_date] string Filter by start date range. Example: >2026-05-01
     * @queryParam filter[until_date] string Filter by end date range. Example: <2026-12-31
     * @queryParam filter[type] string Filter by type. Example: Normal
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\ReservationTemplateResource
     * @apiResourceModel App\Models\ReservationTemplate
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', ReservationTemplate::class);
        
        $queryInstance = new ReservationTemplateQuery();
        $query = $queryInstance->query($request->all());
        $query = $queryInstance->applyPermissionScope($query, 'reservation_template');

        $templates = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return ReservationTemplateResource::collection($templates);
    }
    /**
     * View Reservation Template
     *
     * Get details of a specific reservation template.
     *
     * @authenticated
     * @apiResource App\Http\Resources\ReservationTemplateResource
     * @apiResourceModel App\Models\ReservationTemplate with=sportField,creator
     */
    public function show(ReservationTemplate $template): ReservationTemplateResource
    {
        $this->authorize('view', $template);

        return new ReservationTemplateResource($template->load(['sportField', 'creator']));
    }

    /**
     * Create Reservation Template
     *
     * Create a new reservation template.
     *
     * @authenticated
     * @bodyParam title string optional Template title.
     * @bodyParam from_date string optional Start date (Y-m-d). Example: 2026-05-01
     * @bodyParam until_date string optional End date (Y-m-d).
     * @bodyParam days_of_week int[] required Array of days (0=Sun, 6=Sat). Example: [1, 3, 5]
     * @bodyParam sport_field_id int required Sport field ID.
     * @bodyParam start_time string required Time (H:i). Example: 09:00
     * @bodyParam end_time string required Time (H:i). Example: 10:00
     * @bodyParam reserver_type string required The type of reserver (User or Group). Example: User
     * @bodyParam reserver_id int required ID of the reserver.
     * @bodyParam type string required Normal, Capacity, or Unavailability.
     * @bodyParam type_data object optional Data for specific reservation types.
     * @bodyParam type_data.max_people int optional Required if type is Capacity. Maximum number of attendees. Example: 10
     * @bodyParam type_data.reason string optional Available if type is Unavailability. The reason for the unavailability. Example: Maintenance
     * @apiResource App\Http\Resources\ReservationTemplateResource status=201
     * @apiResourceModel App\Models\ReservationTemplate with=sportField,creator
     * @apiResourceAdditional message="Reservation template created successfully."
     */
    public function store(Request $request): ReservationTemplateResource|JsonResponse
    {
        $result = $this->templateService->store($request->all());

        return $result->toApiResponse(201, resource: $result->data ? new ReservationTemplateResource($result->data) : null);
    }

    /**
     * Update Reservation Template
     *
     * Update an existing reservation template.
     *
     * @authenticated
     * @bodyParam title string optional
     * @bodyParam from_date string optional
     * @bodyParam until_date string optional
     * @bodyParam days_of_week int[] required
     * @bodyParam sport_field_id int required
     * @bodyParam start_time string required
     * @bodyParam end_time string required
     * @bodyParam reserver_type string required The type of reserver (User or Group). Example: User
     * @bodyParam reserver_id int required
     * @bodyParam type string required
     * @bodyParam type_data object optional Data for specific reservation types.
     * @bodyParam type_data.max_people int optional Required if type is Capacity. Maximum number of attendees. Example: 10
     * @bodyParam type_data.reason string optional Available if type is Unavailability.
     * @apiResource App\Http\Resources\ReservationTemplateResource
     * @apiResourceModel App\Models\ReservationTemplate with=sportField,creator
     * @apiResourceAdditional message="Reservation template updated successfully."
     */
    public function update(Request $request, ReservationTemplate $template): ReservationTemplateResource|JsonResponse
    {
        $result = $this->templateService->update($template, $request->all());

        return $result->toApiResponse(resource: $result->data ? new ReservationTemplateResource($result->data) : null);
    }

    /**
     * Delete Reservation Template
     *
     * Delete a reservation template.
     *
     * @authenticated
     * @response {
     *  "message": "Reservation template deleted successfully."
     * }
     */
    public function destroy(ReservationTemplate $template): JsonResponse
    {
        $result = $this->templateService->destroy($template);

        return $result->toApiResponse();
    }
}
