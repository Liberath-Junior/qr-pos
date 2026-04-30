<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\Tenantable;

class MenuItem extends Model
{
    use Tenantable, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'description',
        'base_price', 'image', 'is_available', 'prep_time',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'prep_time' => 'integer',
        ];
    }

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function cartItems() { return $this->hasMany(CartItem::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
