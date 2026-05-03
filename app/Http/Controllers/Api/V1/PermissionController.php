<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Permissions
 *
 * APIs for retrieving system permissions.
 */
class PermissionController extends Controller
{
    /**
     * List Permissions
     *
     * Get a list of available system permissions. 
     * If the user has 'manage_global_permission_global', they see all permissions. 
     * Otherwise, they only see permissions with the 'group' scope.
     *
     * @authenticated
     * @apiResourceCollection App\Http\Resources\PermissionResource
     * @apiResourceModel App\Models\Permission
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->user()->can('manage_global_permission_global')) {
            $permissions = Permission::all();
        } else {
            $permissions = Permission::scope('group')->get();
        }

        return PermissionResource::collection($permissions);
    }
}
