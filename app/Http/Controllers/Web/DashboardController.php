<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Category;
use App\Models\City;
use App\Models\Service;
use App\Services\BookingService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.index', 'summary'),
            'provider' => view('provider.dashboard', [
                'business' => $business = $user->business,
                'bookings' => $business?->bookings()->with(['service', 'customer'])->latest('id')->paginate(10),
            ]),
            default => view('customer.dashboard', [
                'bookings' => $user->bookings()->with(['service', 'business'])->latest('id')->paginate(10),
            ]),
        };
    }

    /** Toko milik akun ini saja: 1 akun penyedia = 1 usaha. */
    public function shop(Request $request)
    {
        $business = $request->user()->business;

        return view('provider.shop', [
            'business' => $business,
            'services' => $business?->services()->latest('id')->get() ?? collect(),
            'cities' => City::orderBy('name')->get(), 'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function reviews(Request $request)
    {
        $user = $request->user();
        $query = $user->role === 'provider'
            ? \App\Models\Review::where('business_id', $user->business?->id ?? 0)->where('status', 'approved')
            : \App\Models\Review::whereHas('booking', fn ($q) => $q->where('customer_id', $user->id));

        return view('pages.my-reviews', [
            'reviews' => $query->with('business')->latest('id')->paginate(12),
            'pending' => $user->role === 'customer'
                ? $user->bookings()->with(['service', 'business'])->where('status', 'completed')->doesntHave('review')->latest('id')->limit(20)->get()
                : collect(),
        ]);
    }

    public function store(BookingRequest $request, BookingService $bookings)
    {
        $data = $request->validated();
        $booking = $bookings->create($request->user(), Service::with('category')->findOrFail($data['service_id']), $data);

        return redirect()->route('bookings.show', $booking)->with('ok', 'Booking terkirim ke penyedia.');
    }

    public function show(Request $request, Booking $booking)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || $booking->customer_id === $user->id
            || $booking->business->user_id === $user->id, 403);

        return view('partials.booking', ['booking' => $booking->load(['service', 'business', 'customer', 'histories.user'])]);
    }

    public function review(Request $request, Booking $booking, \App\Services\ReviewService $reviews)
    {
        $data = $request->validate([
            'rating' => 'required|numeric|between:1,5|multiple_of:0.5',
            'comment' => ['required', 'string', 'min:10', 'max:600', 'not_regex:/https?:\/\//i'],
        ]);
        $reviews->createOwn($request->user(), $booking, $data, $request->ip());

        return back()->with('ok', 'Terima kasih. Ulasanmu sudah tayang di beranda.');
    }

    public function update(Request $request, Booking $booking, BookingService $bookings)
    {
        $data = $request->validate([
            'action' => 'required|in:accept,reject,estimate,approve,decline,start,complete,cancel',
            'amount' => 'required_if:action,estimate|nullable|integer|min:1000|max:100000000',
            'note' => 'nullable|string|max:255',
        ]);
        $bookings->transition($booking, $request->user(), $data['action'], $data['amount'] ?? null, $data['note'] ?? null);

        return back()->with('ok', 'Status booking diperbarui.');
    }
}
