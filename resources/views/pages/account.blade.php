@extends('layouts.app')
@section('title', 'Akun saya')
@section('content')
@php($u = auth()->user())
<section class="wrap narrow"><div class="dashhead"><span class="eyebrow">Kelola akun</span><h1>Akun saya</h1><p>{{ $u->email }}</p></div>
<h2>Data diri</h2>
<form method="post" action="{{ route('account.update') }}" class="form card pad">@csrf
    <label>Nama<input name="name" required value="{{ old('name', $u->name) }}"></label>
    <label>Email<input type="email" name="email" required value="{{ old('email', $u->email) }}"></label>
    <label>Nomor HP<input name="phone" required value="{{ old('phone', $u->phone) }}"></label>
    <button class="btn">Simpan data</button>
</form>
<h2>Ganti kata sandi</h2>
<form method="post" action="{{ route('account.password') }}" class="form card pad">@csrf
    <label>Kata sandi sekarang<input type="password" name="current_password" required></label>
    <label>Kata sandi baru (min 8, huruf dan angka)<input type="password" name="password" required></label>
    <label>Ulangi kata sandi baru<input type="password" name="password_confirmation" required></label>
    <button class="btn">Ganti kata sandi</button>
</form></section>
@endsection
