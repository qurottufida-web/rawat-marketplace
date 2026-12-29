@extends('layouts.app')
@section('title', $booking->code)
@section('content')
@php($u = auth()->user())
<section class="wrap narrow"><h1 class="mt">{{ $booking->code }}</h1>
<div class="card pad">
    @if ($u->role !== 'admin')<a class="btn ghost chatbtn" href="{{ route('chat.show', [$booking->business_id, $booking->customer_id]) }}">✉ Chat {{ $u->role === 'customer' ? 'penyedia' : 'pelanggan' }}</a>@endif
    <span class="badge">{{ $booking->label() }}</span>
    <h3>{{ $booking->service->name }} — {{ $booking->business->name }}</h3>
    <p><b>{{ $booking->scheduleText() }}</b><br>
       Harga awal: Rp{{ number_format($booking->total_price, 0, ',', '.') }}<br>
       @if ($booking->issue)Keluhan: {{ $booking->issue }}<br>@endif
       {{ $booking->customer->name }} · {{ $booking->customer->phone }}<br>{{ $booking->address }}<br>{{ $booking->notes }}</p>
    @if ($booking->estimate_amount)<p><b>Estimasi: Rp{{ number_format($booking->estimate_amount, 0, ',', '.') }}</b> {{ $booking->estimate_note }}</p>@endif

    @php($actions = match (true) {
        $u->role === 'provider' => ['pending' => ['accept' => 'Terima', 'reject' => 'Tolak'], 'accepted' => ['estimate' => 'Kirim estimasi'], 'approved' => ['start' => 'Mulai kerjakan'], 'in_progress' => ['complete' => 'Tandai selesai']][$booking->status] ?? [],
        $u->role === 'customer' => ['pending' => ['cancel' => 'Batalkan'], 'accepted' => ['cancel' => 'Batalkan'], 'estimated' => ['approve' => 'Setujui estimasi', 'decline' => 'Tolak estimasi']][$booking->status] ?? [],
        default => [],
    })
    @php($actions = $booking->service->type() === 'rental' ? array_replace($actions, array_intersect_key(['start' => 'Barang diserahkan', 'complete' => 'Barang sudah kembali'], $actions)) : $actions)
    @if ($actions)
        <form method="post" action="{{ route('bookings.update', $booking) }}" class="form">@csrf
            @isset($actions['estimate'])<label>Estimasi biaya (Rp)<input type="number" name="amount" min="1000" required></label>@endisset
            <label>Catatan<input name="note" maxlength="255"></label>
            <div class="actions">@foreach ($actions as $key => $label)<button class="btn" name="action" value="{{ $key }}">{{ $label }}</button>@endforeach</div>
        </form>
    @endif
    @if ($u->role === 'customer' && $booking->status === 'completed')
        @if ($booking->review)
            <p class="note">Ulasanmu @include('partials.stars', ['rating' => $booking->review->rating]) — {{ ['pending' => 'menunggu persetujuan admin', 'approved' => 'sudah tayang', 'rejected' => 'tidak ditayangkan'][$booking->review->status] }}.</p>
        @else
            <form method="post" action="{{ route('bookings.review', $booking) }}" class="form" id="ulasan">@csrf
                <h3>Beri ulasan</h3>
                <label>Rating<select name="rating">@foreach ([5, 4.5, 4, 3.5, 3, 2.5, 2, 1.5, 1] as $n)<option value="{{ $n }}" @selected(old('rating', 5) == $n)>{{ $n }} bintang</option>@endforeach</select></label>
                <label>Komentar<textarea name="comment" required minlength="10" maxlength="600">{{ old('comment') }}</textarea></label>
                <button class="btn gold">Kirim ulasan</button>
            </form>
        @endif
    @endif
</div>
<h2>Riwayat status</h2>
<ol class="timeline">@foreach ($booking->histories as $h)<li><b>{{ \App\Models\Booking::LABELS[$h->to_status] }}</b> · {{ $h->created_at->format('d/m H:i') }} oleh {{ $h->user->name }} <small>{{ $h->note }}</small></li>@endforeach</ol>
</section>
@endsection
