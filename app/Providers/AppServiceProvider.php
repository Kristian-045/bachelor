<?php

namespace App\Providers;

use App\Services\GroupService;
use App\Services\SportFieldService;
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
        GroupService::class => GroupService::class,
        SportFieldService::class => SportFieldService::class,
    ];

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceHttps($this->app->isProduction());
        App::setLocale('cs');
    }
}
