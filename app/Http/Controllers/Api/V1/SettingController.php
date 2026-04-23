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
     */
    public function update(Request $request): SettingResource|JsonResponse
    {
        $request->validate([
            'key' => 'required|string|exists:settings,key',
            'value' => 'required',
        ]);

        $result = $this->settingService->update($request->key, $request->value);

        if ($result->isError()) {
            return response()->json(['message' => $result->message], 422);
        }

        return new SettingResource($result->data);
    }
}
