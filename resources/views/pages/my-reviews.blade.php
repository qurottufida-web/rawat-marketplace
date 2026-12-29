@extends('layouts.app')
@section('title', 'Ulasan')
@section('content')
<section class="wrap narrow"><div class="dashhead"><span class="eyebrow">Ulasan</span><h1>{{ auth()->user()->role === 'provider' ? 'Ulasan untuk usahamu' : 'Ulasan saya' }}</h1></div>
@if ($pending->isNotEmpty())
    <h2>Belum diulas</h2>
    @foreach ($pending as $bk)
        <div class="card pad row"><span><b>{{ $bk->service->name }}</b><small>{{ $bk->business->name }} · {{ $bk->scheduleText() }}</small></span><a class="btn" href="{{ route('bookings.show', $bk) }}#ulasan">Beri ulasan</a></div>
    @endforeach
@endif
<h2>Daftar ulasan</h2>
@forelse ($reviews as $r)
    <div class="card pad review"><b>{{ auth()->user()->role === 'provider' ? $r->name : $r->business->name }}</b> @include('partials.stars', ['rating' => $r->rating])<p>{{ $r->comment }}</p><small>♥ {{ $r->likes }} suka{{ $r->status === 'approved' ? '' : ' · tidak ditayangkan' }}</small></div>
@empty <p>Belum ada ulasan.</p> @endforelse
{{ $reviews->links('partials.pager') }}
</section>
@endsection
