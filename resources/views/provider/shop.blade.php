@extends('layouts.app')
@section('title', 'Toko saya')
@push('head')<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">@endpush
@section('content')
@php($b = $business)
<section class="wrap"><div class="dashhead"><span class="eyebrow">Toko saya</span><h1>{{ $b->name ?? 'Lengkapi profil usaha' }}</h1><p>Satu akun mengelola satu usaha: profil, jadwal, layanan, dan harga.</p></div>
@if ($b)
<p>Status verifikasi: <span class="badge s-{{ $b->status }}">{{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'suspended' => 'Ditangguhkan'][$b->status] }}</span>
@if ($b->status === 'approved')<a href="{{ route('business.show', $b->slug) }}">Lihat halaman toko →</a>@endif</p>
<h2 id="layanan">Layanan & harga</h2>
<p class="muted">{{ ['visit' => 'Harga per kunjungan.', 'rental' => 'Harga per hari, isi juga stok unit.', 'session' => 'Harga per jam.'][$b->category->booking_type] }}</p>
@foreach ($services as $s)
    <div class="card pad"><form method="post" action="{{ route('provider.services.update', $s->id) }}" class="inline">@csrf @method('PUT')
        <input name="name" value="{{ $s->name }}" required><input type="number" name="price" value="{{ $s->price }}" required>
        @if ($b->category->booking_type === 'rental')<input type="number" name="stock" value="{{ $s->stock }}" min="1" aria-label="Stok unit" required>@elseif ($b->category->booking_type === 'visit')<input type="number" name="duration_minutes" value="{{ $s->duration_minutes }}" aria-label="Durasi menit" required>@endif<input name="description" value="{{ $s->description }}" placeholder="Deskripsi">
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked($s->is_active)> Aktif</label><button class="btn">Simpan</button></form>
        <form method="post" action="{{ route('provider.services.destroy', $s->id) }}" onsubmit="return confirm('Hapus layanan?')">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form></div>
@endforeach
<form method="post" action="{{ route('provider.services.store') }}" class="inline card pad">@csrf
    <input name="name" placeholder="Nama layanan" required><input type="number" name="price" placeholder="Harga (Rp)" required>
    @if ($b->category->booking_type === 'rental')<input type="number" name="stock" placeholder="Stok unit" min="1" required>@elseif ($b->category->booking_type === 'visit')<input type="number" name="duration_minutes" placeholder="Durasi (menit)" value="60" required>@endif<input name="description" placeholder="Deskripsi"><button class="btn gold">Tambah</button>
</form>
@endif

<h2 id="profil">Profil, lokasi & jadwal</h2>
<form method="post" action="{{ route('provider.profile') }}" enctype="multipart/form-data" class="form card pad">@csrf
    <label>Nama usaha<input name="name" required value="{{ old('name', $b->name ?? '') }}"></label>
    <label>Kota<select name="city_id">@foreach ($cities as $c)<option value="{{ $c->id }}" @selected(old('city_id', $b->city_id ?? '') == $c->id)>{{ $c->name }}</option>@endforeach</select></label>
    <label>Kecamatan<select name="district">@foreach (\App\Models\Business::DISTRICTS as $d)<option @selected(old('district', $b->district ?? '') === $d)>{{ $d }}</option>@endforeach</select></label>
    <label>Kategori<select name="category_id">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $b->category_id ?? '') == $c->id)>{{ $c->name }}</option>@endforeach</select></label>
    <label>Deskripsi<textarea name="description" required minlength="20">{{ old('description', $b->description ?? '') }}</textarea></label>
    <label>Alamat<input name="address" required value="{{ old('address', $b->address ?? '') }}"></label>
    <p>Cari alamat lalu geser dengan mengklik titik yang tepat di peta.</p>
    <button type="button" class="btn ghost" id="geocode">Cari alamat di peta</button>
    <p class="muted">Lebih akurat: di Google Maps, klik kanan titik tokomu, salin angkanya, lalu tempel di kolom Latitude.</p>
    <div id="picker"></div>
    <label>Latitude<input name="latitude" required value="{{ old('latitude', $b->latitude ?? -7.5666) }}"></label>
    <label>Longitude<input name="longitude" required value="{{ old('longitude', $b->longitude ?? 110.8167) }}"></label>
    <label>WhatsApp (628…)<input name="whatsapp" required value="{{ old('whatsapp', $b->whatsapp ?? '') }}"></label>
    <label>Buka<input type="time" name="open_time" required value="{{ old('open_time', substr($b->open_time ?? '08:00', 0, 5)) }}"></label>
    <label>Tutup<input type="time" name="close_time" required value="{{ old('close_time', substr($b->close_time ?? '17:00', 0, 5)) }}"></label>
    <div class="actions">@foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $n => $d)<label class="check"><input type="checkbox" name="open_days[]" value="{{ $n + 1 }}" @checked(in_array($n + 1, old('open_days', $b->open_days ?? [1, 2, 3, 4, 5, 6])))> {{ $d }}</label>@endforeach</div>
    <label>Foto (jpg/png/webp, maks 1 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
    <button class="btn">Simpan profil</button>
</form>
</section>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="{{ asset('js/picker.js') }}"></script>
@endpush
