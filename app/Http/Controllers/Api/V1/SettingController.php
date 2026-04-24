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
     * @bodyParam key string required The setting key.
     * @bodyParam value mixed required The new value.
     * @apiResource App\Http\Resources\SettingResource
     * @apiResourceModel App\Models\Setting
     * @apiResourceAdditional message="Setting updated successfully."
     */
    public function update(Request $request): SettingResource|JsonResponse
    {
        $request->validate([
            'key' => 'required|string|exists:settings,key',
            'value' => 'required',
        ]);

        $result = $this->settingService->update($request->key, $request->value);

        return $result->toApiResponse(resource: $result->data ? new SettingResource($result->data) : null);
    }
}
