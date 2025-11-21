<?php

namespace App\Providers;

use App\Services\Contracts\ItemServiceInterface;
use App\Services\Contracts\RoleServiceInterface;
use App\Services\ItemService;
use App\Services\RegisterService;
use App\Services\RoleService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            RoleServiceInterface::class,
            RoleService::class
        );

        $this->app->bind(
            ItemServiceInterface::class,
            ItemService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
