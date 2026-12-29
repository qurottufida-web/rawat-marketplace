<?php

namespace App\Services;

use App\Exceptions\DomainException;
use App\Models\Booking;
use App\Models\Business;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * C3: seluruh aturan booking ada di sini. Controller web dan API hanya memanggil.
 */
class BookingService
{
    /** Status yang masih "memegang" jadwal penyedia. */
    public const BLOCKING = ['pending', 'accepted', 'estimated', 'approved', 'in_progress'];

    /** [status asal => [aksi => [role pelaku, status tujuan]]] */
    private const FLOW = [
        'pending' => ['accept' => ['provider', 'accepted'], 'reject' => ['provider', 'rejected'], 'cancel' => ['customer', 'cancelled']],
        'accepted' => ['estimate' => ['provider', 'estimated'], 'cancel' => ['customer', 'cancelled']],
        'estimated' => ['approve' => ['customer', 'approved'], 'decline' => ['customer', 'declined']],
        'approved' => ['start' => ['provider', 'in_progress']],
        'in_progress' => ['complete' => ['provider', 'completed']],
    ];

    /** Satu pintu booking untuk tiga jenis layanan; $data sudah tervalidasi. */
    public function create(User $customer, Service $service, array $data): Booking
    {
        if ($customer->role !== 'customer') {
            throw new DomainException('Hanya akun customer yang bisa membuat booking.', 403);
        }

        return DB::transaction(function () use ($customer, $service, $data) {
            // Kunci baris bisnis: request bersamaan diproses bergantian, jadi tidak bisa dobel.
            $business = Business::whereKey($service->business_id)->lockForUpdate()->firstOrFail();

            if ($business->status !== 'approved' || ! $service->is_active) {
                throw new DomainException('Layanan ini sedang tidak tersedia.', 422);
            }

            $plan = match ($service->type()) {
                'rental' => $this->planRental($business, $service, $data),
                'session' => $this->planTimed($business, $service, $data, (int) $data['hours'] * 60)
                    + ['total_price' => $service->price * (int) $data['hours']],
                default => $this->planTimed($business, $service, $data, $service->duration_minutes)
                    + ['total_price' => $service->price, 'issue' => $data['issue']],
            };

            $booking = Booking::create($plan + [
                'code' => 'RW-'.strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'business_id' => $business->id,
                'service_id' => $service->id,
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
                'status' => 'pending',
            ]);
            $this->log($booking, $customer, null, 'pending', 'Permintaan booking dibuat');

            return $booking;
        });
    }

    /** Kunjungan & sesi: satu rentang jam, tidak boleh bentrok. */
    private function planTimed(Business $business, Service $service, array $data, int $minutes): array
    {
        $start = Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['time']);
        $end = $start->copy()->addMinutes($minutes);
        $this->assertWithinSchedule($business, $start, $end);

        if ($this->overlaps($business->id, $start, $end)) {
            throw new DomainException('Jadwal bentrok dengan booking lain. Pilih jam berbeda.');
        }

        return ['scheduled_at' => $start, 'ends_at' => $end, 'quantity' => 1];
    }

    /** Penyewaan: rentang tanggal dan jumlah unit, dibatasi stok. */
    private function planRental(Business $business, Service $service, array $data): array
    {
        $from = Carbon::createFromFormat('Y-m-d', $data['start_date'])->startOfDay();
        $to = Carbon::createFromFormat('Y-m-d', $data['end_date'])->startOfDay();
        $days = (int) $from->diffInDays($to) + 1;

        if ($from->lt(today()) || $to->lt($from) || $days > 14) {
            throw new DomainException('Lama sewa harus 1 sampai 14 hari, mulai hari ini atau sesudahnya.', 422);
        }
        $openDays = array_map('intval', $business->open_days ?? []);
        if (! in_array($from->isoWeekday(), $openDays, true) || ! in_array($to->isoWeekday(), $openDays, true)) {
            throw new DomainException('Tanggal ambil atau kembali jatuh pada hari libur penyedia.', 422);
        }
        $left = $this->availableUnits($service, $data['start_date'], $data['end_date']);
        if ((int) $data['quantity'] > $left) {
            throw new DomainException("Stok tidak cukup. Tersisa $left unit pada tanggal itu.");
        }

        return [
            'scheduled_at' => $from, 'ends_at' => $to->copy()->setTime(23, 59),
            'quantity' => (int) $data['quantity'],
            'total_price' => $service->price * $days * (int) $data['quantity'],
        ];
    }

    /** Stok dikurangi pemakaian tertinggi per hari pada rentang itu. */
    public function availableUnits(Service $service, string $start, string $end): int
    {
        $peak = 0;
        for ($day = Carbon::parse($start)->startOfDay(); $day->lte(Carbon::parse($end)); $day->addDay()) {
            $used = Booking::where('service_id', $service->id)
                ->whereIn('status', self::BLOCKING)
                ->where('scheduled_at', '<=', $day->copy()->endOfDay())
                ->where('ends_at', '>=', $day)
                ->sum('quantity');
            $peak = max($peak, (int) $used);
        }

        return max(0, $service->stock - $peak);
    }

    public function transition(Booking $booking, User $actor, string $action, ?int $amount = null, ?string $note = null): Booking
    {
        return DB::transaction(function () use ($booking, $actor, $action, $amount, $note) {
            $booking = Booking::with('business')->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            $owns = match ($actor->role) {
                'customer' => $booking->customer_id === $actor->id,
                'provider' => $booking->business->user_id === $actor->id && $booking->business->status === 'approved',
                default => false,
            };
            if (! $owns) {
                throw new DomainException('Booking ini bukan milik Anda.', 403);
            }

            $rule = self::FLOW[$booking->status][$action] ?? null;
            if (! $rule || $rule[0] !== $actor->role) {
                throw new DomainException("Aksi \"$action\" tidak berlaku untuk status \"{$booking->label()}\".");
            }
            if ($action === 'estimate' && (! $amount || $amount < 1000)) {
                throw new DomainException('Estimasi biaya minimal Rp1.000.', 422);
            }

            $from = $booking->status;
            $booking->status = $rule[1];
            if ($action === 'estimate') {
                $booking->estimate_amount = $amount;
                $booking->estimate_note = $note;
            }
            $booking->save();
            $this->log($booking, $actor, $from, $rule[1], $note);

            return $booking;
        });
    }

    /** Daftar jam mulai (tiap 30 menit) beserta ketersediaannya. */
    public function slots(Business $business, Service $service, string $date, int $hours = 1): array
    {
        $day = Carbon::createFromFormat('Y-m-d', $date)->startOfDay();
        if (! in_array($day->isoWeekday(), array_map('intval', $business->open_days ?? []), true)) {
            return [];
        }

        $minutes = $service->type() === 'session' ? $hours * 60 : $service->duration_minutes;
        $slots = [];
        $start = $day->copy()->setTimeFromTimeString($business->open_time);
        $close = $day->copy()->setTimeFromTimeString($business->close_time);
        while ($start->copy()->addMinutes($minutes) <= $close) {
            $end = $start->copy()->addMinutes($minutes);
            $slots[] = [
                'time' => $start->format('H:i'),
                'available' => $start->isFuture() && ! $this->overlaps($business->id, $start, $end),
            ];
            $start->addMinutes(30);
        }

        return $slots;
    }

    private function overlaps(int $businessId, Carbon $start, Carbon $end): bool
    {
        return Booking::where('business_id', $businessId)
            ->whereIn('status', self::BLOCKING)
            ->where('scheduled_at', '<', $end)
            ->where('ends_at', '>', $start)
            ->exists();
    }

    private function assertWithinSchedule(Business $business, Carbon $start, Carbon $end): void
    {
        if ($start->isPast()) {
            throw new DomainException('Jadwal harus di waktu yang akan datang.', 422);
        }
        $open = $start->copy()->setTimeFromTimeString($business->open_time);
        $close = $start->copy()->setTimeFromTimeString($business->close_time);
        $dayOpen = in_array($start->isoWeekday(), array_map('intval', $business->open_days ?? []), true);

        if (! $dayOpen || $start < $open || $end > $close) {
            throw new DomainException('Jadwal di luar jam operasional penyedia.', 422);
        }
    }

    private function log(Booking $booking, User $user, ?string $from, string $to, ?string $note): void
    {
        $booking->histories()->create([
            'user_id' => $user->id, 'from_status' => $from, 'to_status' => $to, 'note' => $note,
        ]);
    }
}
