<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function assertTenantAccess(\Illuminate\Database\Eloquent\Model $model): void
    {
        abort_unless(
            $model->restaurant_id === app(\App\Services\TenantManager::class)->getRestaurantId(),
            403,
            'You do not have access to this resource.'
        );
    }
}
