<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Concerns\Tenantable;

class User extends Authenticatable
{
    use HasApiTokens, Tenantable;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];




    /**
     * System admin must be created without a restaurant_id.
     */

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function paymentLogs()
    {
        return $this->hasMany(OrderPaymentLog::class, 'paid_by');
    }

    public function isSystemAdmin(): bool
    {
        return $this->role === 'system_admin';
    }


    public function isSystemAdminWritable(): bool
    {
        return true;
    }
    protected function skipTenantEnforcement(): bool
    {
        return !$this->exists && $this->role === 'system_admin';
    }
}
