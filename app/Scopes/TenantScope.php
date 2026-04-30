<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Services\TenantManager;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! method_exists($model, 'isTenantable') || ! $model->isTenantable()) {
            return;
        }

        if (app()->runningInConsole()) {
            return;
        }

        $tenant = app(TenantManager::class);

        // System admin bypass
        if ($tenant->isSystemAdmin()) {
            return;
        }

        // If there's no tenant context yet (e.g., during login), allow
        // the User model to be queried without filtering. This is safe
        // because it only happens for unauthenticated/guest requests.
        if (! $tenant->hasRestaurant()) {
            if ($model instanceof \App\Models\User) {
                return;
            }
            throw new \RuntimeException('Missing tenant context for ' . get_class($model));
        }

        $builder->where(
            $model->getTable() . '.restaurant_id',
            $tenant->getRestaurantId()
        );
    }
}
