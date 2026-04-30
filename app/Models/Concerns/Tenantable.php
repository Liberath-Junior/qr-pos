<?php

namespace App\Models\Concerns;

use App\Scopes\TenantScope;
use App\Services\TenantManager;

trait Tenantable
{
    public static function bootTenantable(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model) {
            $manager = app(TenantManager::class);

            // System admin bypass – only for models that explicitly allow it
            if ($manager->isSystemAdmin() && method_exists($model, 'isSystemAdminWritable') && $model->isSystemAdminWritable()) {
                return;
            }

            if ($manager->hasRestaurant()) {
                $model->restaurant_id = $manager->getRestaurantId();
                return;
            }

            throw new \RuntimeException('Missing tenant context during model creation for ' . get_class($model));
        });
    }

    public function isTenantable(): bool
    {
        return true;
    }
}
