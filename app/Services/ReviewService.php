<?php

namespace App\Services;

use App\Exceptions\DomainException;
use App\Models\Booking;
use App\Models\Review;
use App\Models\User;

class ReviewService
{
    /** Tanpa login: kode booking + nomor HP atau email pemesan. */
    public function create(array $data, string $ip): Review
    {
        $booking = Booking::with('customer')->where('code', strtoupper(trim($data['code'])))->first();
        $contact = trim($data['phone']);
        $matches = $booking && (str_contains($contact, '@')
            ? strcasecmp($contact, $booking->customer->email) === 0
            : $this->digits($contact) === $this->digits($booking->customer->phone));

        if (! $matches) {
            throw new DomainException('Kode booking atau nomor HP/email tidak cocok. Kalau lupa, masuk ke akun lalu beri ulasan dari halaman pesanan.', 422);
        }

        return $this->store($booking, $data['name'], $data, $ip);
    }

    /** Pelanggan yang sudah masuk: cukup dibuktikan dengan kepemilikan booking. */
    public function createOwn(User $user, Booking $booking, array $data, string $ip): Review
    {
        if ($booking->customer_id !== $user->id) {
            throw new DomainException('Booking ini bukan milik Anda.', 403);
        }

        return $this->store($booking, $user->name, $data, $ip);
    }

    private function store(Booking $booking, string $name, array $data, string $ip): Review
    {
        if ($booking->status !== 'completed') {
            throw new DomainException('Ulasan hanya bisa dikirim setelah layanan selesai.');
        }
        if ($booking->review()->exists()) {
            throw new DomainException('Booking ini sudah pernah diulas.');
        }

        return Review::create([
            'booking_id' => $booking->id, 'business_id' => $booking->business_id, 'name' => $name,
            'rating' => $data['rating'], 'comment' => $data['comment'], 'status' => 'approved',
            'ip_hash' => hash('sha256', $ip.config('app.key')),
        ]);
    }

    /** Samakan 08xx, 628xx, dan +628xx. */
    private function digits(?string $phone): string
    {
        return preg_replace('/^(62|0)/', '', preg_replace('/\D/', '', (string) $phone));
    }
}
