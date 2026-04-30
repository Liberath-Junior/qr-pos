<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Tenantable;

class Order extends Model
{
    use Tenantable;

    protected $fillable = [
        'table_id', 'guest_session_id', 'order_number',
        'status', 'subtotal', 'tax', 'discount', 'total', 'notes',
    ];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function table() { return $this->belongsTo(Table::class); }
    public function guestSession() { return $this->belongsTo(GuestSession::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function paymentLogs() { return $this->hasMany(OrderPaymentLog::class); }
}
