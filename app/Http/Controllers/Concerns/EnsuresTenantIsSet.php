<?php

namespace App\Http\Controllers\Concerns;

use App\Services\TenantManager;

trait EnsuresTenantIsSet
{
    protected function ensureTenantContext(): void
    {
        $tenant = app(TenantManager::class);

        if (! $tenant->hasRestaurant() && auth()->check() && auth()->user()->restaurant_id) {
            $tenant->setRestaurantId(auth()->user()->restaurant_id);
        }
    }
}
