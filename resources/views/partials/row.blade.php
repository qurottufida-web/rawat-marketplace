<a class="row card pad" href="{{ route('bookings.show', $bk) }}">
    <span><b>{{ $bk->service->name }}</b><small>{{ $bk->business->name }}@if ($who ?? false) · {{ $bk->customer->name }}@endif</small><small>{{ $bk->scheduleText() }} · {{ $bk->code }}</small></span>
    <span class="end"><b>Rp{{ number_format($bk->estimate_amount ?? $bk->total_price, 0, ',', '.') }}</b><small>{{ $bk->estimate_amount ? 'Estimasi' : 'Harga awal' }}</small><span class="badge s-{{ $bk->status }}">{{ $bk->label() }}</span></span>
</a>
