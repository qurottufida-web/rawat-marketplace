<?php

namespace App\Services;

use App\Models\Business;

class CatalogService
{
    /** Satu query katalog dipakai halaman web dan API. */
    public function search(array $filter)
    {
        return Business::approved()
            ->with(['city', 'category'])
            ->withMin(['services as price_from' => fn ($q) => $q->where('is_active', true)], 'price')
            ->withAvg(['reviews as rating' => fn ($q) => $q->where('status', 'approved')], 'rating')
            ->withCount(['reviews as reviews_count' => fn ($q) => $q->where('status', 'approved')])
            ->when($filter['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$term%")
                ->orWhere('address', 'like', "%$term%")
                ->orWhereHas('services', fn ($s) => $s->where('name', 'like', "%$term%"))))
            ->when($filter['category'] ?? null, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($filter['city'] ?? null, fn ($q, $slug) => $q->whereHas('city', fn ($c) => $c->where('slug', $slug)))
            ->when($filter['type'] ?? null, fn ($q, $t) => $q->whereHas('category', fn ($c) => $c->where('booking_type', $t)))
            ->when($filter['district'] ?? null, fn ($q, $d) => $q->where('district', $d))
            ->orderByDesc('reviews_count')
            ->orderBy('name')
            ->limit(100)
            ->get();
    }

    public function present(Business $b): array
    {
        return [
            'name' => $b->name, 'slug' => $b->slug, 'category' => $b->category->name, 'city' => $b->city->name,
            'address' => $b->address, 'latitude' => $b->latitude, 'longitude' => $b->longitude,
            'price_from' => $b->price_from !== null ? (int) $b->price_from : null,
            'rating' => $b->rating ? round($b->rating, 1) : null, 'reviews_count' => (int) $b->reviews_count,
            'is_demo' => $b->is_demo, 'district' => $b->district, 'type' => $b->category->booking_type,
            'photo' => $b->photo ? asset($b->photo) : \App\Support\Photo::url($b->category->slug),
            'url' => route('business.show', $b->slug),
        ];
    }
}
