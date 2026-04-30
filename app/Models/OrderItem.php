<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Tenantable;

class OrderItem extends Model
{
    use Tenantable;

    protected $fillable = ['order_id', 'menu_item_id', 'quantity', 'unit_price', 'total_price'];

    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->restaurant_id =
                $model->order?->restaurant_id
                ?? app(\App\Services\TenantManager::class)->requireRestaurantId();
        });
    }

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function menuItem() { return $this->belongsTo(MenuItem::class); }
}
