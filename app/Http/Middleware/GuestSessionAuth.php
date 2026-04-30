<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\GuestSession;
use App\Services\TenantManager;

class GuestSessionAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (! $token) {
            abort(401, 'Guest token required.');
        }

        $session = GuestSession::where('token', $token)->first();

        if (! $session) {
            abort(401, 'Invalid guest session.');
        }

        if ($session->expires_at && now()->greaterThan($session->expires_at)) {
            $session->delete();
            abort(401, 'Guest session expired.');
        }

        $session->update(['last_activity_at' => now()]);

        $tenant = app(TenantManager::class);

        // Bind tenant context for all subsequent queries
        if ($tenant->hasRestaurant()) {
            if ($tenant->getRestaurantId() !== $session->restaurant_id) {
                abort(409, 'Tenant context mismatch.');
            }
        } else {
            $tenant->setRestaurantId($session->restaurant_id);
        }

        // Attach session to request for controllers
        $request->merge(['guest_session' => $session]);

        return $next($request);
    }
}
