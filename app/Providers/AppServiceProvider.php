<?php

namespace App\Providers;

use App\Services\CalendarService;
use App\Services\CapacityReservationService;
use App\Services\GroupService;
use App\Services\GroupUserService;
use App\Services\GuestService;
use App\Services\ReservationService;
use App\Services\SportFieldService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        SportFieldService::class => SportFieldService::class,

    ];

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceHttps($this->app->isProduction());
        App::setLocale('cs');

        Model::preventLazyLoading(!$this->app->isProduction());
    }
}
