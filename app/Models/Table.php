<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Tenantable;

class Table extends Model
{
    use Tenantable;

    protected $fillable = ['number', 'capacity', 'qr_token'];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function guestSessions() { return $this->hasMany(GuestSession::class); }
    public function orders() { return $this->hasMany(Order::class); }
}
