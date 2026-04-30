<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Tenantable;

class GuestSession extends Model
{
    use Tenantable;

    protected $fillable = [
        'table_id', 'token', 'guest_name',
        'last_activity_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'last_activity_at' => 'datetime',
        ];
    }

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function table() { return $this->belongsTo(Table::class); }
    public function cartItems() { return $this->hasMany(CartItem::class); }
    public function orders() { return $this->hasMany(Order::class); }
}
