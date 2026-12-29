<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $guarded = [];
    protected $casts = ['rating' => 'float'];

    public function business() { return $this->belongsTo(Business::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
}
