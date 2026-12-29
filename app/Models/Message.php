<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];
    protected $casts = ['read_at' => 'datetime'];

    public function business() { return $this->belongsTo(Business::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }

    /** Pesan pada percakapan milik pengguna ini. */
    public function scopeFor($q, User $u)
    {
        return $u->role === 'provider' ? $q->where('business_id', $u->business?->id ?? 0) : $q->where('customer_id', $u->id);
    }

    public static function unread(User $u): int
    {
        return static::for($u)->where('sender_id', '!=', $u->id)->whereNull('read_at')->count();
    }
}
