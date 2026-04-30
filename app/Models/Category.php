<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Tenantable;

class Category extends Model
{
    use Tenantable;

    protected $fillable = ['name'];

    public function restaurant() { return $this->belongsTo(Restaurant::class); }
    public function menuItems() { return $this->hasMany(MenuItem::class); }
}
