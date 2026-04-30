<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Restaurant;

class EnsureRestaurantAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        // System admin bypass
        if ($user->isSystemAdmin()) {
            return $next($request);
        }

        $restaurant = $request->route('restaurant');

        if ($restaurant instanceof Restaurant) {
            if ($user->restaurant_id !== $restaurant->id) {
                abort(403, 'Unauthorized restaurant access.');
            }
        } elseif ($user->restaurant_id === null) {
            abort(403, 'No restaurant assigned.');
        }

        return $next($request);
    }
}
