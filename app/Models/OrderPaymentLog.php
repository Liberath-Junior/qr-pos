<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Tenantable;

class OrderPaymentLog extends Model
{
    use Tenantable;

    protected $fillable = ['order_id', 'paid_by', 'amount', 'method', 'paid_at'];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            if ($model->role === 'system_admin') {
                return; // skip tenant injection
            }
        });
    }

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function paidByUser() { return $this->belongsTo(User::class, 'paid_by'); }
}
