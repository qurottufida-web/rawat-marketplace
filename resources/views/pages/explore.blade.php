@extends('layouts.app')
@section('title', 'Jelajahi')
@push('head')<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">@endpush
@section('content')
<section class="wrap">
    <h1 class="mt">Jasa di sekitar Surakarta</h1><p class="muted">Ketuk penanda untuk melihat penyedia, atau urutkan dari lokasimu.</p>
    <form id="filter" class="filters" action="{{ route('explore') }}">
        <input name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Nama, layanan, atau lokasi" maxlength="60">
        <select name="category"><option value="">Semua kategori</option>
            @foreach ($categories->groupBy('booking_type') as $t => $group)<optgroup label="{{ \App\Models\Category::TYPES[$t] }}">@foreach ($group as $c)<option value="{{ $c->slug }}" @selected(($filter['category'] ?? '') === $c->slug)>{{ $c->name }}</option>@endforeach</optgroup>@endforeach
        </select>
        <select name="city"><option value="">Semua kota</option>
            @foreach ($cities as $c)<option value="{{ $c->slug }}" @selected(($filter['city'] ?? '') === $c->slug)>{{ $c->name }}</option>@endforeach
        </select>
        <select name="district"><option value="">Semua kecamatan</option>
            @foreach (\App\Models\Business::DISTRICTS as $d)<option @selected(($filter['district'] ?? '') === $d)>{{ $d }}</option>@endforeach
        </select>
        <button class="btn">Cari</button>
    </form>
    <div class="tabs"><button data-tab="list" class="on">Daftar</button><button data-tab="map">Peta</button></div>
    <div class="split" id="split">
        <div>
            <p id="count">{{ count($items) }} penyedia</p>
            <div id="results" class="list">
                @forelse ($items as $i) @include('partials.card', ['i' => $i]) @empty <p>Belum ada penyedia yang cocok.</p> @endforelse
            </div>
        </div>
        <div class="mapbox"><div class="maptools"><button type="button" id="locate" class="btn">Lokasi saya</button><button type="button" id="reset" class="btn gold">Tampilan awal</button></div><div id="map" data-items='@json($items)' data-api="{{ url('api/businesses') }}"></div></div>
    </div>
</section>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="{{ asset('js/explore.js') }}"></script>
@endpush
