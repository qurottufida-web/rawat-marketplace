@extends('layouts.app')
@section('title', 'Pesanan masuk')
@section('content')
@php($b = $business)
<section class="wrap"><div class="dashhead"><span class="eyebrow">Ruang kerja penyedia</span><h1>{{ $b->name ?? 'Selamat datang' }}</h1><p>Pesanan yang masuk ke usahamu.</p></div>
@if ($b)
<div class="stats">
    <div><b>{{ $b->bookings()->where('status', 'pending')->count() }}</b>Perlu ditanggapi</div>
    <div><b>{{ $b->bookings()->where('status', 'completed')->count() }}</b>Selesai</div>
    <div><b>{{ $b->services()->count() }}</b>Layanan</div>
</div>
<h2 id="booking">Pesanan masuk</h2>
@forelse ($bookings as $bk)
    @include('partials.row', ['who' => true])
@empty <p>Belum ada pesanan.</p> @endforelse
{{ $bookings->links('partials.pager') }}
@else
<div class="card pad"><p>Lengkapi profil usaha dulu agar bisa diverifikasi admin.</p><a class="btn" href="{{ route('shop') }}">Isi profil toko</a></div>
@endif
</section>
@endsection
