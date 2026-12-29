<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    public const STATUSES = ['pending', 'approved', 'rejected', 'suspended'];

    public const DISTRICTS = ['Banjarsari', 'Jebres', 'Laweyan', 'Pasar Kliwon', 'Serengan'];

    protected $fillable = ['district', 'city_id', 'category_id', 'name', 'description', 'address', 'latitude', 'longitude',
        'whatsapp', 'open_time', 'close_time', 'open_days'];
    protected $casts = ['latitude' => 'float', 'longitude' => 'float', 'open_days' => 'array', 'is_demo' => 'boolean'];

    public function scopeApproved($q) { return $q->where('status', 'approved'); }
    public function user() { return $this->belongsTo(User::class); }
    public function city() { return $this->belongsTo(City::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function services() { return $this->hasMany(Service::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function reviews() { return $this->hasMany(Review::class); }

    public function whatsappUrl(): string
    {
        $text = rawurlencode("Halo {$this->name}, saya menemukan Anda di RAWAT.");

        return "https://wa.me/{$this->whatsapp}?text={$text}";
    }
}
