<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Tenantable;

class CartItem extends Model
{
    use Tenantable;

    protected $fillable = ['guest_session_id', 'menu_item_id', 'quantity', 'unit_price'];

    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->restaurant_id =
                $model->guestSession?->restaurant_id
                ?? app(\App\Services\TenantManager::class)->requireRestaurantId();
        });
    }

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function guestSession() { return $this->belongsTo(GuestSession::class); }
    public function menuItem() { return $this->belongsTo(MenuItem::class); }
}
