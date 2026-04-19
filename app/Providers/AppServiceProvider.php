<?php

namespace App\Providers;

use App\Services\CalendarService;
use App\Services\CapacityReservationService;
use App\Services\GroupService;
use App\Services\GroupUserService;
use App\Services\GuestService;
use App\Services\ReservationGeneratorService;
use App\Services\ReservationService;
use App\Services\ReservationTemplateService;
use App\Services\RoleService;
use App\Services\SettingService;
use App\Services\SportFieldService;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Blaze\Blaze;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * All of the container singletons that should be registered.
     *
     * @var array
     */
    public $singletons = [
        CalendarService::class => CalendarService::class,
        CapacityReservationService::class => CapacityReservationService::class,
        GroupService::class => GroupService::class,
        GroupUserService::class => GroupUserService::class,
        GuestService::class => GuestService::class,
        ReservationService::class => ReservationService::class,
        ReservationGeneratorService::class => ReservationGeneratorService::class,
        ReservationTemplateService::class => ReservationTemplateService::class,
        RoleService::class => RoleService::class,
        SettingService::class => SettingService::class,
        SportFieldService::class => SportFieldService::class,
    ];

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability, $arguments) {
            // Check if email verification is required and user is unverified
            if (!$user->hasVerifiedEmail()) {
                $requireVerification = app(SettingService::class)->get('email_verification_enabled', true);

                if ($requireVerification === true) {
                    // Allow view-related actions to fall back to policies (read-only access)
                    $viewAbilities = ['view', 'viewAny', 'view_hidden_group_global'];
                    if (!in_array($ability, $viewAbilities)) {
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
            $groupId = $groupOrId instanceof Group ? $groupOrId->id : (is_numeric($groupOrId) ? (int)$groupOrId : null);

            if ($groupId !== null) {
                if ($user->getGroupPermission($groupId)?->contains($ability)) {
                    return true;
                }
            }

            // Priority 3: Fallback (return null to check Policies)
            return null;
        });

        Blaze::optimize()
            //components
            ->in(resource_path('views/components/calendar'))
            ->in(resource_path('views/components/form'))
            ->in(resource_path('views/components/profile'))
            ->in(resource_path('views/components/reservation'))
            ->in(resource_path('views/components/settings'))
            ->in(resource_path('views/components/skeleton'));

        URL::forceHttps($this->app->isProduction());
        App::setLocale('cs');

        Model::shouldBeStrict($this->app->isLocal());
    }
}
