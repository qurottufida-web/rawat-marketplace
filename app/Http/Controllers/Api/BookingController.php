<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Requests\ReviewRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Services\BookingService;
use App\Services\ReviewService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! $user->is_active || ! Hash::check($data['password'], $user->password)) {
            return ApiResponse::error('Email atau password salah.', 401);
        }
        $token = Str::random(48);
        $user->forceFill(['api_token' => hash('sha256', $token)])->save();

        return ApiResponse::ok(['token' => $token, 'role' => $user->role]);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = $user->role === 'provider'
            ? Booking::where('business_id', $user->business?->id ?? 0)
            : Booking::where('customer_id', $user->id);

        return ApiResponse::ok($query->with(['service', 'business'])->latest('id')->limit(50)->get()->map(fn ($b) => $this->present($b)));
    }

    public function store(BookingRequest $request, BookingService $bookings)
    {
        $data = $request->validated();
        $booking = $bookings->create($request->user(), Service::with('category')->findOrFail($data['service_id']), $data);

        return ApiResponse::ok($this->present($booking), 201, 'Booking dibuat.');
    }

    public function update(Request $request, Booking $booking, BookingService $bookings)
    {
        $data = $request->validate([
            'action' => 'required|in:accept,reject,estimate,approve,decline,start,complete,cancel',
            'amount' => 'required_if:action,estimate|nullable|integer|min:1000|max:100000000',
            'note' => 'nullable|string|max:255',
        ]);
        $booking = $bookings->transition($booking, $request->user(), $data['action'], $data['amount'] ?? null, $data['note'] ?? null);

        return ApiResponse::ok($this->present($booking), 200, 'Status diperbarui.');
    }

    public function review(ReviewRequest $request, ReviewService $reviews)
    {
        $review = $reviews->create($request->validated(), $request->ip());

        return ApiResponse::ok(['id' => $review->id, 'status' => $review->status], 201, 'Ulasan terkirim.');
    }

    /** Suka pada ulasan yang sudah tayang; tiap klik menambah satu. */
    public function like(int $review)
    {
        $row = \App\Models\Review::where('status', 'approved')->findOrFail($review);
        $row->increment('likes');

        return ApiResponse::ok(['id' => $row->id, 'likes' => (int) $row->likes]);
    }

    private function present(Booking $b): array
    {
        return [
            'code' => $b->code, 'status' => $b->status, 'business' => $b->business->name,
            'service' => $b->service->name, 'type' => $b->service->type(),
            'scheduled_at' => $b->scheduled_at->toIso8601String(), 'ends_at' => $b->ends_at->toIso8601String(),
            'quantity' => $b->quantity, 'total_price' => $b->total_price,
            'estimate_amount' => $b->estimate_amount,
        ];
    }
}
