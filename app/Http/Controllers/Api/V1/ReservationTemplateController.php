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
     * @queryParam filter[sport_field_id] int Filter by sport field ID.
     * @queryParam filter[reserver_type] string Filter by reserver type.
     * @queryParam filter[reserver_id] int Filter by reserver ID.
     * @queryParam page[number] int The page number. Example: 1
     * @queryParam page[size] int The number of items per page. Example: 15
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
     */
    public function store(Request $request): ReservationTemplateResource|JsonResponse
    {
        $result = $this->templateService->store($request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new ReservationTemplateResource($result->data);
    }

    /**
     * Update Reservation Template
     *
     * Update an existing reservation template.
     *
     * @authenticated
     */
    public function update(Request $request, ReservationTemplate $template): ReservationTemplateResource|JsonResponse
    {
        $result = $this->templateService->update($template, $request->all());

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new ReservationTemplateResource($result->data);
    }

    /**
     * Delete Reservation Template
     *
     * Delete a reservation template.
     *
     * @authenticated
     */
    public function destroy(ReservationTemplate $template): JsonResponse
    {
        $result = $this->templateService->destroy($template);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
