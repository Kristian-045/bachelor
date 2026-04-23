<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationTemplateResource;
use App\Models\ReservationTemplate;
use App\Services\ReservationTemplateService;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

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
     */
    public function index()
    {
        $this->authorize('viewAny', ReservationTemplate::class);
        $templates = QueryBuilder::for(ReservationTemplate::class)
            ->allowedFilters([
                AllowedFilter::exact('sport_field_id'),
                'reserver_type',
                'reserver_id',
            ])
            ->get();

        return ReservationTemplateResource::collection($templates);
    }

    /**
     * View Reservation Template
     * 
     * Get details of a specific reservation template.
     * 
     * @authenticated
     */
    public function show(ReservationTemplate $template)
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
    public function store(Request $request)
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
    public function update(Request $request, ReservationTemplate $template)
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
    public function destroy(ReservationTemplate $template)
    {
        $result = $this->templateService->destroy($template);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return response()->json(['message' => $result->message]);
    }
}
