<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'booking_type'];

    public const TYPES = ['visit' => 'Jasa kunjungan', 'rental' => 'Penyewaan', 'session' => 'Jasa sesi'];

    public function businesses() { return $this->hasMany(Business::class); }
}
