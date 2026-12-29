<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const LABELS = [
        'pending' => 'Menunggu penyedia', 'accepted' => 'Diterima', 'rejected' => 'Ditolak penyedia',
        'estimated' => 'Menunggu persetujuan estimasi', 'approved' => 'Estimasi disetujui',
        'declined' => 'Estimasi ditolak', 'in_progress' => 'Dikerjakan', 'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $guarded = [];
    protected $casts = ['scheduled_at' => 'datetime', 'ends_at' => 'datetime', 'estimate_amount' => 'integer'];

    public function scheduleText(): string
    {
        return match ($this->service->type()) {
            'rental' => $this->scheduled_at->translatedFormat('d M Y').' – '.$this->ends_at->translatedFormat('d M Y').' · '.$this->quantity.' unit',
            default => $this->scheduled_at->translatedFormat('d M Y, H:i').'–'.$this->ends_at->format('H:i').' WIB',
        };
    }

    public function getRouteKeyName() { return 'code'; }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function business() { return $this->belongsTo(Business::class); }
    public function service() { return $this->belongsTo(Service::class); }
    public function histories() { return $this->hasMany(BookingHistory::class)->orderBy('id'); }
    public function review() { return $this->hasOne(Review::class); }
    public function label(): string { return self::LABELS[$this->status] ?? $this->status; }
}
