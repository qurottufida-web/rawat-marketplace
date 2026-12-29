<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Business;
use App\Models\Category;
use App\Models\City;
use App\Services\CatalogService;
use App\Services\ReviewService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home(CatalogService $catalog)
    {
        return view('pages.home', ['categories' => Category::orderBy('name')->get(), 'featured' => $catalog->search([])->take(8)->map(fn ($b) => $catalog->present($b)),
            'testimonials' => \App\Models\Review::with('business')->where('status', 'approved')->latest('id')->limit(12)->get(),
            'reviewCount' => \App\Models\Review::where('status', 'approved')->count(),
            'reviewAvg' => round((float) \App\Models\Review::where('status', 'approved')->avg('rating'), 1),
            'stats' => [
                'Penyedia jasa' => Business::approved()->count(),
                'Pilihan layanan' => \App\Models\Service::where('is_active', true)->count(),
                'Pekerjaan selesai' => \App\Models\Booking::where('status', 'completed')->count(),
                'Kecamatan' => count(Business::DISTRICTS),
            ]]);
    }

    public function explore(Request $request, CatalogService $catalog)
    {
        $filter = array_filter($request->only('q', 'category', 'city', 'district', 'type'), 'is_string');

        return view('pages.explore', [
            'filter' => $filter, 'items' => $catalog->search($filter)->map(fn ($b) => $catalog->present($b)),
            'categories' => Category::orderBy('name')->get(), 'cities' => City::orderBy('name')->get(),
        ]);
    }

    public function show(string $slug)
    {
        $business = Business::approved()->with(['city', 'category', 'services' => fn ($q) => $q->where('is_active', true)])
            ->where('slug', $slug)->firstOrFail();

        return view('pages.business', [
            'b' => $business,
            'reviews' => $business->reviews()->where('status', 'approved')->latest()->limit(20)->get(),
        ]);
    }

    public function report(Request $request, string $slug)
    {
        $business = Business::approved()->where('slug', $slug)->firstOrFail();
        $data = $request->validate(['reason' => 'required|string|min:10|max:500', 'website' => 'nullable|max:0']);
        $business->hasMany(\App\Models\Report::class)->create(['reason' => $data['reason']]);

        return back()->with('ok', 'Laporan terkirim ke admin.');
    }

    public function review(ReviewRequest $request, ReviewService $reviews)
    {
        $reviews->create($request->validated(), $request->ip());

        return redirect()->route('review')->with('ok', 'Terima kasih. Ulasanmu sudah tayang di beranda.');
    }
}
