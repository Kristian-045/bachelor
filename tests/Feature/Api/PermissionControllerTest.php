<?php

use App\Models\Permission;
use App\Models\User;

describe('PermissionController - index', function () {
    it('allows authorized user with global permission to list all permissions', function () {
        // Permission scope 'global' and 'group' are seeded
        $user = $this->userWithGlobalPermissions('manage_global_permission_global');

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/permissions");

        $response->assertStatus(200);
        
        $totalPermissionsCount = Permission::count();
        $response->assertJsonCount($totalPermissionsCount, 'data');
    });

    it('allows user without global permission to only list group permissions', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson("/api/v1/permissions");

        $response->assertStatus(200);

        $groupPermissionsCount = Permission::scope('group')->count();
        $response->assertJsonCount($groupPermissionsCount, 'data');
        
        // Additional verification: ensure no global permissions are in the response
        $responseData = collect($response->json('data'));
        $hasGlobal = $responseData->contains('scope', 'global');
        
        expect($hasGlobal)->toBeFalse();
    });
});
