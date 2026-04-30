<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\Table;
use App\Models\Category;
use App\Models\MenuItem;
use App\Services\TenantManager;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(TenantManager::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Table binding
        Route::bind('table', function ($value) {
            $tenant = app(TenantManager::class);
            if (! $tenant->hasRestaurant() && auth()->check() && auth()->user()->restaurant_id) {
                $tenant->setRestaurantId(auth()->user()->restaurant_id);
            }

            return Table::withoutGlobalScope(\App\Scopes\TenantScope::class)
                ->where('id', $value)
                ->where('restaurant_id', $tenant->getRestaurantId())
                ->firstOrFail();
        });

        // Category binding
        Route::bind('category', function ($value) {
            $tenant = app(TenantManager::class);
            if (! $tenant->hasRestaurant() && auth()->check() && auth()->user()->restaurant_id) {
                $tenant->setRestaurantId(auth()->user()->restaurant_id);
            }

            return Category::withoutGlobalScope(\App\Scopes\TenantScope::class)
                ->where('id', $value)
                ->where('restaurant_id', $tenant->getRestaurantId())
                ->firstOrFail();
        });

        // MenuItem binding (note: route parameter is `menu_item` because of resource route)
        Route::bind('menu_item', function ($value) {
            $tenant = app(TenantManager::class);
            if (! $tenant->hasRestaurant() && auth()->check() && auth()->user()->restaurant_id) {
                $tenant->setRestaurantId(auth()->user()->restaurant_id);
            }

            return MenuItem::withoutGlobalScope(\App\Scopes\TenantScope::class)
                ->where('id', $value)
                ->where('restaurant_id', $tenant->getRestaurantId())
                ->firstOrFail();
        });
    }
}
