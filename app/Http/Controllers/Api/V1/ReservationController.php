<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Models\SportField;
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
     * @queryParam filter[reservers] string Filter by reservers (Type:ID comma-separated). Example: User:1,Group:5
     * @queryParam filter[type] string Filter by reservation type (Normal, Capacity, Unavailability). Example: Normal
     * @queryParam filter[date_from] date Filter reservations starting from this date. Example: 2026-05-01
     * @queryParam filter[date_to] date Filter reservations starting until this date. Example: 2026-05-31
     * @queryParam filter[verified] string Filter by verification status (yes, no). Example: yes
     * @queryParam sort string Sort by start_time, created_at, etc. Example: -start_time
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=capacity,unavailability
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $queryInstance = new ReservationQuery();
        $query = $queryInstance->query($request->all());
        $query = $queryInstance->applyPermissionScope($query, 'reservation');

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
     * @queryParam filter[sport_fields] string Filter by sport field IDs.
     * @queryParam filter[type] string Filter by reservation type.
     * @queryParam filter[date_from] date Filter by date.
     * @queryParam filter[date_to] date Filter by date.
     * @queryParam sort string Sort by start_time, created_at, etc.
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
     * @apiResourceCollection App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=capacity,unavailability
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

        $reservations = $query
            ->paginate($request->input('page.size', 15), ['*'], 'page.number')
            ->withQueryString();

        return ReservationResource::collection($reservations);
    }    /**
     * View Reservation
     *
     * Get details of a specific reservation.
     * @apiResource App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=sportField,attendees.user,capacity,unavailability
     */
    public function show(Reservation $reservation): ReservationResource
    {
        $this->authorize('view', $reservation);

        return new ReservationResource($reservation->load(['sportField', 'attendees.user']));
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
     * @apiResourceModel App\Models\Reservation with=sportField,attendees.user,capacity,unavailability
     * @apiResourceAdditional message="Reservation created successfully."
     */
    public function store(Request $request): ReservationResource|JsonResponse
    {
        $reserverType = $request->input('reserver_type');
        $isGuest = $reserverType === 'Guest' || $reserverType === 'App\Models\Guest';

        if ($isGuest) {
            $result = $this->reservationService->storeAsGuest($request->all(), $request->input('guest_data', []));
        } else {
            $result = $this->reservationService->store($request->all());
        }

        return $result->toApiResponse(201, resource: $result->data ? new ReservationResource($result->data) : null);
    }

    /**
     * Update Reservation
     *
     * Update an existing reservation.
     *
     * @authenticated
     * @bodyParam sport_field_id int required
     * @bodyParam date string required
     * @bodyParam start_time string required
     * @bodyParam end_time string required
     * @bodyParam type string required
     * @bodyParam reserver_type string required The type of reserver (User, Group, or Guest). Example: User
     * @bodyParam reserver_id int required
     * @bodyParam type_data object optional Data for specific reservation types.
     * @bodyParam type_data.max_people int optional Required if type is Capacity.
     * @bodyParam type_data.cost int optional Available if type is Capacity. The cost per person. Example: 150
     * @bodyParam type_data.reason string optional Available if type is Unavailability.
     * @apiResource App\Http\Resources\ReservationResource
     * @apiResourceModel App\Models\Reservation with=sportField,attendees.user,capacity,unavailability
     * @apiResourceAdditional message="Reservation updated successfully."
     */
    public function update(Request $request, Reservation $reservation): ReservationResource|JsonResponse
    {
        $result = $this->reservationService->update($reservation, $request->all());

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
     * Calendar Data
     *
     * Get calendar data for a sport field and date range.
     *
     * @queryParam sport_field_id int required.
     * @queryParam start string required date (Y-m-d).
     * @queryParam end string required date (Y-m-d).
     * @response {
     *  "2026-05-01": [
     *    {
     *      "id": 1,
     *      "title": "FC Barcelona Training",
     *      "start": "2026-05-01 10:00",
     *      "end": "2026-05-01 11:00",
     *      "type": "Normal"
     *    }
     *  ]
     * }
     */
    public function calendar(Request $request, CalendarService $calendarService): JsonResponse
    {
        $request->validate([
            'sport_field_id' => 'required|exists:sport_fields,id',
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $sportField = SportField::find($request->sport_field_id);
        $data = (new CalendarService(
            sport_fields: [$sportField->id],
            selected_date: Carbon::parse($request->start)
        ))->getWeekReservations();

        return response()->json($data);
    }

    /**
     * Search Reservers
     *
     * Search for users or groups that can be used as reservers.
     *
     * @authenticated
     *
     * @queryParam search string required.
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
