<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\City;
use App\Services\BookingService;
use App\Services\CatalogService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function cities() { return ApiResponse::ok(City::orderBy('name')->get(['name', 'slug', 'latitude', 'longitude'])); }

    public function categories() { return ApiResponse::ok(Category::orderBy('name')->get(['name', 'slug', 'booking_type'])); }

    public function index(Request $request, CatalogService $catalog)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:60'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'city' => ['nullable', 'string', 'exists:cities,slug'],
            'type' => ['nullable', 'in:visit,rental,session'],
            'district' => ['nullable', 'string', 'in:'.implode(',', Business::DISTRICTS)],
        ]);

        return ApiResponse::ok($catalog->search($filter)->map(fn ($b) => $catalog->present($b)));
    }

    public function show(string $slug)
    {
        $b = Business::approved()->where('slug', $slug)->firstOrFail();

        return ApiResponse::ok([
            'name' => $b->name, 'slug' => $b->slug, 'description' => $b->description, 'address' => $b->address,
            'latitude' => $b->latitude, 'longitude' => $b->longitude, 'is_demo' => $b->is_demo,
            'services' => $b->services()->where('is_active', true)->get(['id', 'name', 'price', 'duration_minutes', 'stock']),
            'booking_type' => $b->category->booking_type,
        ]);
    }

    public function slots(Request $request, string $slug, BookingService $bookings)
    {
        $business = Business::approved()->where('slug', $slug)->firstOrFail();
        $service = $business->services()->where('is_active', true)->findOrFail((int) $request->query('service_id'));

        // Penyewaan: jawabannya sisa unit pada rentang tanggal.
        if ($service->type() === 'rental') {
            $data = $request->validate([
                'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
                'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date', 'before_or_equal:'.now()->addDays(60)->toDateString()],
            ]);

            return ApiResponse::ok(['available_units' => $bookings->availableUnits($service, $data['start_date'], $data['end_date'])]);
        }
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'hours' => ['nullable', 'integer', 'between:1,8'],
        ]);

        return ApiResponse::ok($bookings->slots($business, $service, $data['date'], $data['hours'] ?? 1));
    }
}
