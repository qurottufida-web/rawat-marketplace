@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
<h2>Buat Akun</h2><p class="muted">Sebagai pelanggan atau penyedia jasa</p>
<form method="post" action="{{ route('register') }}" class="form two">@csrf
    <label class="full">Daftar sebagai<select name="role"><option value="customer">Customer</option><option value="provider" @selected(old('role', request('role')) === 'provider')>Penyedia jasa</option></select></label>
    <label>Nama<input name="name" required value="{{ old('name') }}"></label>
    <label>Nomor HP<input name="phone" required placeholder="08…" value="{{ old('phone') }}"></label>
    <label class="full">Email<input type="email" name="email" required value="{{ old('email') }}"></label>
    <label>Kata sandi<input type="password" name="password" required placeholder="min 8, huruf+angka"></label>
    <label>Ulangi<input type="password" name="password_confirmation" required></label>
    <button class="btn wide full">Buat akun</button>
</form>
<p class="center">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
