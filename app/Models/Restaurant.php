<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = ['name', 'location', 'phone', 'logo'];

    public function users() { return $this->hasMany(User::class); }
    public function tables() { return $this->hasMany(Table::class); }
    public function categories() { return $this->hasMany(Category::class); }
    public function menuItems() { return $this->hasMany(MenuItem::class); }
    public function guestSessions() { return $this->hasMany(GuestSession::class); }
    public function orders() { return $this->hasMany(Order::class); }
}
