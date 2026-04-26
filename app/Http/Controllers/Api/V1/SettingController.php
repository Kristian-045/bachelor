<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Settings
 *
 * APIs for managing system settings.
 */
class SettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * List Settings
     *
     * Get a list of all system settings.
     *
     * @authenticated
     * @apiResourceCollection App\Http\Resources\SettingResource
     * @apiResourceModel App\Models\Setting
     * @response {
     *  "data": [
     *    {
     *      "id": 1,
     *      "key": "reservation_cancel_window",
     *      "description": "Čas v minutách, kdy uživatelé a hosté již nemohou upravovat nebo smazat rezervaci před jejím začátkem",
     *      "value": "30",
     *      "value_type": "integer",
     *      "created_at": "2026-01-01T00:00:00.000000Z",
     *      "updated_at": "2026-01-01T00:00:00.000000Z"
     *    }
     *  ]
     * }
     */
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Setting::class);
        $settings = Setting::all();

        return SettingResource::collection($settings);
    }

    /**
     * Update Setting
     *
     * Update a specific system setting.
     *
     * @authenticated
     *
     * @bodyParam value mixed required The new value. Example: 10
     * @response {
     *  "data": {
     *    "id": 1,
     *    "key": "reservation_cancel_window",
     *    "description": "Čas v minutách, kdy uživatelé a hosté již nemohou upravovat nebo smazat rezervaci před jejím začátkem",
     *    "value": "10",
     *    "value_type": "integer",
     *    "created_at": "2026-01-01T00:00:00.000000Z",
     *    "updated_at": "2026-01-01T00:00:00.000000Z"
     *  },
     *  "message": "Setting updated successfully."
     * }
     */
    public function update(Request $request, Setting $setting): SettingResource|JsonResponse
    {
        $request->validate([
            'value' => 'required',
        ]);

        $result = $this->settingService->update($setting, $request->value);

        return $result->toApiResponse(resource: $result->data ? new SettingResource($result->data) : null);
    }
}
