@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
<h2>Masuk ke Akun</h2><p class="muted">Silakan masuk menggunakan akun terdaftar</p>
<form method="post" action="{{ route('login') }}" class="form">@csrf
    <label>Email<input type="email" name="email" required value="{{ old('email') }}" autocomplete="username" placeholder="nama@email.com"></label>
    <label>Kata sandi<input type="password" name="password" required autocomplete="current-password" placeholder="••••••••"></label>
    <div class="between"><label class="check"><input type="checkbox" name="remember"> Ingat saya</label><a href="{{ route('password.help') }}">Lupa kata sandi?</a></div>
    <button class="btn wide">Masuk</button>
</form>
<p class="center">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
@endsection
