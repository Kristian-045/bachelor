<?php

namespace App\Providers;

use App\Models\ReservationAttendee;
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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Blaze\Blaze;

class AppServiceProvider extends ServiceProvider
{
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
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureAppUrl();
        $this->configureLocalization();
        $this->configureModels();
        $this->optimizeBladeComponents();
    }

    /**
     * Force HTTPS in production environments.
     */
    private function configureAppUrl(): void
    {
        URL::forceHttps($this->app->isProduction());
    }

    /**
     * Set the application locale.
     */
    private function configureLocalization(): void
    {
        App::setLocale('cs');
    }

    /**
     * Configure Eloquent models to be strict in local development.
     */
    private function configureModels(): void
    {
        // turned on only for development
//        Model::shouldBeStrict($this->app->isLocal());
    }

    /**
     * Optimize specific Blade component paths using Livewire Blaze.
     */
    private function optimizeBladeComponents(): void
    {
        Blaze::optimize()
            ->in(resource_path('views/components/calendar'))
            ->in(resource_path('views/components/form'))
            ->in(resource_path('views/components/profile'))
            ->in(resource_path('views/components/reservation'))
            ->in(resource_path('views/components/settings'))
            ->in(resource_path('views/components/skeleton'));
    }
}
