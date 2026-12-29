@extends('layouts.app')
@section('title', 'Pesanan saya')
@section('content')
<section class="wrap"><div class="dashhead"><span class="eyebrow">Area pelanggan</span><h1>Halo, {{ auth()->user()->name }}</h1><p>Pantau pesanan dan beri ulasan di sini.</p></div>
@php($mine = auth()->user()->bookings())
<div class="stats">
    <div><b>{{ (clone $mine)->count() }}</b>Total pesanan</div>
    <div><b>{{ (clone $mine)->whereIn('status', ['pending', 'accepted', 'estimated', 'approved', 'in_progress'])->count() }}</b>Sedang berjalan</div>
    <div><b>{{ (clone $mine)->where('status', 'completed')->count() }}</b>Selesai</div>
</div>
<p><a class="btn" href="{{ route('explore') }}">Pesan jasa baru</a></p>
<h2 id="pesanan">Riwayat pesanan</h2>
@forelse ($bookings as $bk)
    @include('partials.row')
@empty <p>Belum ada booking. <a href="{{ route('explore') }}">Cari jasa</a></p> @endforelse
{{ $bookings->links('partials.pager') }}
</section>
@endsection
