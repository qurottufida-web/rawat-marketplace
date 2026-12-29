@extends('layouts.auth')
@section('title', 'Lupa kata sandi')
@section('content')
<h2>Lupa kata sandi?</h2>
<p>Hubungi admin RAWAT dari email atau nomor HP yang terdaftar. Admin akan membuatkan kata sandi sementara.</p>
<a class="btn wide" href="{{ route('login') }}">Kembali ke halaman masuk</a>
@endsection
