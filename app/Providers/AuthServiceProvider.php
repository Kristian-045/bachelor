<?php

namespace App\Providers;

use App\Models\Group;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability, $arguments) {
            // Check if email verification is required and user is unverified
            if (! $user->hasVerifiedEmail()) {
                $requireVerification = app(SettingService::class)->get('email_verification_enabled', true);

                if ($requireVerification === true) {
                    // Allow view-related actions to fall back to policies (read-only access)
                    $viewAbilities = ['view', 'viewAny', 'view_hidden_group_global'];
                    if (! in_array($ability, $viewAbilities)) {
                        return false; // Strictly deny all other actions
                    }
                }
            }

            // Priority 1: Check Global database permissions
            if ($user->getGlobalPermissions()->contains($ability)) {
                return true;
            }

            // Priority 2: Check Group-specific database permissions
            $groupOrId = $arguments[0] ?? null;

            $groupId = match (true) {
                $groupOrId instanceof Group => $groupOrId->id,
                is_numeric($groupOrId) => (int) $groupOrId,
                default => null,
            };

            if ($groupId !== null) {
                if ($user->getGroupPermission($groupId)?->contains($ability)) {
                    return true;
                }
            }

            // Priority 3: Fallback (return null to check Policies)
            return null;
        });
    }
}
