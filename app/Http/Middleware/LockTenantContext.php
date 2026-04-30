<?php

namespace App\Http\Middleware;

use Closure;
use App\Services\TenantManager;

class LockTenantContext
{
    public function handle($request, Closure $next)
    {
        // Lock BEFORE request continues (prevents mutation)
        app(TenantManager::class)->lock();

        return $next($request);
    }
}
