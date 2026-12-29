<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // role & is_active sengaja tidak fillable agar tidak bisa diisi dari request.
    protected $fillable = ['name', 'email', 'phone', 'password'];
    protected $hidden = ['password', 'remember_token', 'api_token'];
    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function business() { return $this->hasOne(Business::class); }
    public function bookings() { return $this->hasMany(Booking::class, 'customer_id'); }
}
