<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\TenantManager;

class SetRestaurantContext
{


    public function handle(Request $request, Closure $next)
    {
        \Log::info('SetRestaurantContext ran', ['user_id' => optional($request->user())->id]);


        $tenant = app(TenantManager::class);
        $tenant->reset();

        $user = $request->user();

        if ($user && $user->isSystemAdmin()) {
            $tenant->setSystemAdmin(true);
        } elseif ($user && $user->restaurant_id) {
            $tenant->setRestaurantId($user->restaurant_id);
        }

        return $next($request);
    }
}
