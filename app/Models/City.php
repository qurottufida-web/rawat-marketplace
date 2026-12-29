<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = ['name', 'slug', 'latitude', 'longitude'];

    public function businesses() { return $this->hasMany(Business::class); }
}
