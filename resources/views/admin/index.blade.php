@extends('layouts.app')
@section('title', 'Admin')
@section('content')
@php($t = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'suspended' => 'Ditangguhkan', 'open' => 'Terbuka', 'closed' => 'Ditutup', 'resolved' => 'Selesai', 'customer' => 'Pelanggan', 'provider' => 'Penyedia', 'admin' => 'Admin'])
<section class="wrap"><div class="dashhead"><span class="eyebrow">Panel admin</span><h1>Dasbor</h1></div>
@if ($section === 'summary')
    <div class="grid">@foreach ($stats as $k => $v)<div class="card pad"><b class="num">{{ $v }}</b><p>{{ $k }}</p></div>@endforeach</div>
    <h2>Pesanan terbaru</h2>
    @forelse (\App\Models\Booking::with(['service', 'business', 'customer'])->latest('id')->limit(8)->get() as $bk) @include('partials.row', ['who' => true]) @empty <p>Belum ada pesanan.</p> @endforelse
@elseif (in_array($section, ['categories', 'cities']))
    @foreach ([...$rows->items(), null] as $row)
        <div class="card pad"><form method="post" action="{{ route('admin.tax.save', [$section, $row?->id]) }}" class="inline">@csrf
            <input name="name" value="{{ $row->name ?? '' }}" placeholder="Nama baru" required>
            @if ($section === 'categories')<select name="booking_type">@foreach (\App\Models\Category::TYPES as $k => $v)<option value="{{ $k }}" @selected(($row->booking_type ?? '') === $k)>{{ $v }}</option>@endforeach</select>@endif
            @if ($section === 'cities')<input name="latitude" value="{{ $row->latitude ?? '' }}" placeholder="Latitude" required><input name="longitude" value="{{ $row->longitude ?? '' }}" placeholder="Longitude" required>@endif
            <button class="btn">{{ $row ? 'Simpan' : 'Tambah' }}</button></form>
            @if ($row)<form method="post" action="{{ route('admin.tax.delete', [$section, $row->id]) }}">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form>@endif
        </div>
    @endforeach
@else
    @forelse ($rows as $row)
        <div class="row card pad">
        @if ($section === 'businesses')
            <span><b>{{ $row->name }}</b><small>{{ $row->user->email }} · {{ $row->category->name }} · {{ $row->city->name }} · {{ $row->address }}</small><small>{{ $row->description }}</small></span>
            <form method="post" action="{{ route('admin.business', $row->id) }}" class="inline">@csrf<select name="status">@foreach (\App\Models\Business::STATUSES as $s)<option value="{{ $s }}" @selected($row->status === $s)>{{ $t[$s] ?? $s }}</option>@endforeach</select><button class="btn">Simpan</button></form>
        @elseif ($section === 'users')
            <span><b>{{ $row->name }}</b><small>{{ $row->email }} · {{ $t[$row->role] }} · {{ $row->is_active ? 'aktif' : 'nonaktif' }}</small></span>
            <form method="post" action="{{ route('admin.user.reset', $row->id) }}">@csrf<button class="btn ghost">Reset sandi</button></form>
            <form method="post" action="{{ route('admin.user', $row->id) }}">@csrf<button class="btn">{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
        @elseif ($section === 'services')
            <span><b>{{ $row->name }}</b><small>{{ $row->business->name }} · Rp{{ number_format($row->price, 0, ',', '.') }} · {{ $row->is_active ? 'aktif' : 'nonaktif' }}</small></span>
            <form method="post" action="{{ route('admin.service', $row->id) }}">@csrf<button class="btn">{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
        @elseif ($section === 'reviews')
            <span><b>{{ $row->name }} · {{ $row->rating }}★ · {{ $row->business->name }}</b><small>{{ $row->comment }}</small><small>Status: {{ $t[$row->status] ?? $row->status }}</small></span>
            <form method="post" action="{{ route('admin.review', $row->id) }}" class="inline">@csrf<button class="btn" name="status" value="approved">Tampilkan</button><button class="btn ghost" name="status" value="rejected">Sembunyikan</button></form>
            <form method="post" action="{{ route('admin.review.delete', $row->id) }}">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form>
        @else
            <span><b>{{ $row->business->name }}</b><small>{{ $row->reason }} · {{ $t[$row->status] ?? $row->status }}</small></span>
            @if ($row->status === 'open')<form method="post" action="{{ route('admin.report', $row->id) }}">@csrf<button class="btn">Tutup</button></form>@endif
        @endif
        </div>
    @empty <p>Belum ada data.</p> @endforelse
    {{ $rows->links('partials.pager') }}
@endif
</section>
@endsection
