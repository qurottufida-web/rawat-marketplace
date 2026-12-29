<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price', 'duration_minutes', 'is_active', 'stock'];
    protected $casts = ['is_active' => 'boolean', 'price' => 'integer', 'duration_minutes' => 'integer'];

    /** visit | rental | session, mengikuti kategori layanan. */
    public function type(): string { return $this->category->booking_type; }
    public function unit(): string { return ['visit' => '', 'rental' => '/hari', 'session' => '/jam'][$this->type()]; }

    public function business() { return $this->belongsTo(Business::class); }
    public function category() { return $this->belongsTo(Category::class); }
}
