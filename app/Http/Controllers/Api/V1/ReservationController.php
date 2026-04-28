<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\SportField;
use App\Models\User;
use App\Queries\ReservationQuery;
use App\Services\CalendarService;
use App\Services\ReservationService;
use App\Services\ReserverSearchService;
use Carbon\Carbon;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Reservations
 *
 * APIs for managing reservations.
 */
class ReservationController extends Controller
{
    protected $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    /**
     * List Reservations
     *
     * Get a list of reservations with optional filtering and sorting.
     *
     * @queryParam filter[sport_fields] string Filter by sport field IDs (comma-separated). Example: 1,2
     * @queryParam filter[template_id] string Filter by reservation template IDs (comma-separated). Example: 1,2
     * @queryParam filter[reservers] string Filter by reservers (Type:ID comma-separated). Example: User:1,Group:5
     * @queryParam filter[type] string Filter by reservation type (Normal, Capacity, Unavailability). Example: Normal
     * @queryParam filter[date_from] date Filter reservations starting from this date. Example: 2026-05-01
     * @queryParam filter[date_to] date Filter reservations starting until this date. Example: 2026-05-31
     * @queryParam filter[verified] string Filter by verification status (yes, no). Example: yes
     * @queryParam include string Include related models (comma-separated). Options: reserver, sportField. Example: sportField
     * @queryParam sort string Sort by start_time, created_at, etc. Example: -start_time
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=reserver,capacity,unavailability
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $queryInstance = new ReservationQuery();
        $query = $queryInstance->query($request->all());
        $query = $queryInstance->applyPermissionScope($query, 'reservation');
        $query->with(['capacity', 'unavailability']);

        $reservations = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return ReservationResource::collection($reservations);
    }

    /**
     * List My Reservations
     *
     * Get a list of the authenticated user's reservations.
     *
     * @authenticated
     * @queryParam filter[sport_fields] string Filter by sport field IDs. Example: 1,2
     * @queryParam filter[template_id] string Filter by reservation template IDs. Example: 1,2
     * @queryParam filter[type] string Filter by reservation type. Example: Normal
     * @queryParam filter[date_from] date Filter by date. Example: 2026-05-01
     * @queryParam filter[date_to] date Filter by date. Example: 2026-06-01
     * @queryParam include string Include related models (comma-separated). Options: reserver, sportField. Example: sportField
     * @queryParam sort string Sort by start_time, created_at, etc. Example: -start_time
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=reserver,capacity,unavailability
     */
    public function myReservations(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $params = $request->all();
        // Force filter to only show this user's reservations
        $params['filter']['reservers'] = "User:{$user->id}";

        $queryInstance = new ReservationQuery();
        $query = $queryInstance->query($params);
        $query = $queryInstance->applyPermissionScope($query, 'reservation');
        $query->with(['capacity', 'unavailability']);

        $reservations = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return ReservationResource::collection($reservations);
    }

    /**
     * View Reservation
     *
     * Get details of a specific reservation.
     * @apiResource App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=reserver,sportField,capacity.attendees,unavailability
     */
    public function show(Reservation $reservation): ReservationResource
    {
        $this->authorize('view', $reservation);

        return new ReservationResource($reservation->load(['reserver', 'sportField', 'capacity.attendees', 'capacity', 'unavailability']));
    }

    /**
     * Create Reservation
     *
     * Create a new reservation. Can be as an authenticated user or a guest.
     *
     * @bodyParam sport_field_id int required The sport field ID. Example: 1
     * @bodyParam date string required The date (Y-m-d). Example: 2026-05-01
     * @bodyParam start_time string required The start time (H:i). Example: 10:00
     * @bodyParam end_time string required The end time (H:i). Example: 11:00
     * @bodyParam type string required One of: Normal, Capacity, Unavailability. Example: Normal
     * @bodyParam reserver_type string required The type of reserver (User, Group, or Guest). Example: User
     * @bodyParam reserver_id int required The ID of the reserver. Example: 1
     * @bodyParam guest_data object optional Required only if reserver_type is Guest.
     * @bodyParam guest_data.name string required for guest. Example: John Doe
     * @bodyParam guest_data.email string required for guest. Example: john@example.com
     * @bodyParam guest_data.phone string required for guest. Example: +420123456789
     * @bodyParam guest_data.gdpr_agreement boolean required Must be true for guest. Example: true
     * @bodyParam type_data object optional Data for specific reservation types.
     * @bodyParam type_data.max_people int optional Required if type is Capacity. Maximum number of attendees. Example: 10
     * @bodyParam type_data.cost int optional Available if type is Capacity. The cost per person. Example: 150
     * @bodyParam type_data.reason string optional Available if type is Unavailability. Example: Maintenance
     * @apiResource App\Http\Resources\ReservationResource status=201
     * @apiResourceModel App\Models\Reservation with=reserver,sportField,capacity.attendees,unavailability
     * @apiResourceAdditional message="Reservation created successfully."
     */
    public function store(Request $request): ReservationResource|JsonResponse
    {
        $data = $request->all();
        $data['reserver_type'] = ReservationRequest::normalizeReserverType($data['reserver_type'] ?? null);

        if ($data['reserver_type'] === Guest::class) {
            $result = $this->reservationService->storeAsGuest($data, $request->input('guest_data', []));
        } else {
            $result = $this->reservationService->store($data);
        }

        if ($result->isSuccess()){
            $result->data->load(['reserver', 'sportField', 'capacity.attendees', 'unavailability']);
        }

        return $result->toApiResponse(201, resource: $result->data ? new ReservationResource($result->data) : null);
    }

    /**
     * Update Reservation
     *
     * Update an existing reservation. Supports partial updates; omitted fields will retain their current values.
     *
     * @authenticated
     * @bodyParam sport_field_id int optional The sport field ID. Example: 1
     * @bodyParam date string optional The date (Y-m-d). Example: 2026-05-01
     * @bodyParam start_time string optional The start time (H:i). Example: 10:00
     * @bodyParam end_time string optional The end time (H:i). Example: 11:00
     * @bodyParam type string optional One of: Normal, Capacity, Unavailability. Example: Normal
     * @bodyParam reserver_type string optional The type of reserver (User, Group, or Guest). Example: User
     * @bodyParam reserver_id int optional The ID of the reserver. Example: 1
     * @bodyParam type_data object optional Data for specific reservation types. Existing type data will be merged.
     * @bodyParam type_data.max_people int optional Maximum number of attendees (for Capacity). Example: 10
     * @bodyParam type_data.cost int optional The cost per person (for Capacity). Example: 150
     * @bodyParam type_data.reason string optional The reason (for Unavailability). Example: Maintenance
     * @apiResource App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=reserver,sportField,capacity.attendees,unavailability
     * @apiResourceAdditional message="Reservation updated successfully."
     */
    public function update(Request $request, Reservation $reservation): ReservationResource|JsonResponse
    {
        $data = $request->all();
        if (isset($data['reserver_type'])) {
            $data['reserver_type'] = ReservationRequest::normalizeReserverType($data['reserver_type']);
        }

        $result = $this->reservationService->update($reservation, $data);

        if ($result->isSuccess()){
            $result->data->load(['reserver', 'sportField', 'capacity.attendees', 'unavailability']);
        }

        return $result->toApiResponse(resource: $result->data ? new ReservationResource($result->data) : null);
    }

    /**
     * Delete Reservation
     *
     * Delete a reservation.
     *
     * @authenticated
     * @response {
     *  "message": "Reservation deleted successfully."
     * }
     */
    public function destroy(Reservation $reservation): JsonResponse
    {
        return $this->reservationService->destroy($reservation)->toApiResponse();
    }

    /**
     * Search Reservers
     *
     * Search for users or groups that can be used as reservers.
     *
     * @authenticated
     *
     * @queryParam search string optional The search term. Example: John
     * @response {
     *  "results": [
     *    {
     *      "id": 1,
     *      "name": "John Doe",
     *      "type": "App\\Models\\User"
     *    },
     *    {
     *      "id": 1,
     *      "name": "FC Barcelona",
     *      "type": "App\\Models\\Group"
     *    }
     *  ]
     * }
     */
    public function searchReservers(Request $request, ReserverSearchService $searchService): JsonResponse
    {
        $request->validate(['search' => 'required|string|min:2']);
        $results = $searchService->search($request->user(), $request->search);

        return response()->json($results);
    }
}
