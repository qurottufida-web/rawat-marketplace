@extends('layouts.app')
@section('title', 'Ulasan')
@section('content')
<section class="wrap narrow"><h1 class="mt">Kirim ulasan</h1><p>Tanpa login. Gunakan kode booking dan nomor HP pemesan; layanan harus sudah selesai.</p>
@if (auth()->user()?->role === 'customer')
    <h2>Pesananmu yang belum diulas</h2>
    @forelse (auth()->user()->bookings()->with('service', 'business')->where('status', 'completed')->doesntHave('review')->latest('id')->limit(20)->get() as $bk)
        <div class="row card pad"><span><b>{{ $bk->service->name }} — {{ $bk->business->name }}</b><small>{{ $bk->scheduleText() }}</small></span><a class="btn" href="{{ route('bookings.show', $bk) }}#ulasan">Beri ulasan</a></div>
    @empty <p>Semua pesanan selesai sudah diulas.</p> @endforelse
    <h2>Atau pakai kode booking</h2>
@endif
<form method="post" action="{{ route('review.store') }}" class="form card pad">@csrf
    <label>Kode booking<input name="code" required maxlength="20" value="{{ old('code', request('code')) }}"></label>
    <label>Nomor HP atau email pemesan<input name="phone" required maxlength="120" value="{{ old('phone') }}"></label>
    <label>Nama tampilan<input name="name" required maxlength="60" value="{{ old('name') }}"></label>
    <label>Rating<select name="rating">@foreach ([5, 4.5, 4, 3.5, 3, 2.5, 2, 1.5, 1] as $n)<option value="{{ $n }}" @selected(old('rating', 5) == $n)>{{ $n }} bintang</option>@endforeach</select></label>
    <label>Komentar<textarea name="comment" required minlength="10" maxlength="600">{{ old('comment') }}</textarea></label>
    <input name="website" class="hp" tabindex="-1" autocomplete="off">
    <button class="btn">Kirim ulasan</button>
</form></section>
@endsection
