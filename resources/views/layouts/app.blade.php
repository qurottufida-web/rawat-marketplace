<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#6e1f35">
    <title>@yield('title', 'RAWAT') — Perawatan & perbaikan lokal Solo</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,650&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    @stack('head')
    <link rel="stylesheet" href="{{ asset('css/rawat.css') }}?v=6">
    <script>document.documentElement.classList.add('js')</script>
</head>
@php($role = auth()->user()?->role)
@php($inApp = $role && request()->routeIs('dashboard', 'shop', 'account', 'bookings.show', 'admin.*', 'chat.*', 'my.reviews'))
<body class="{{ $inApp ? 'shell role-'.$role : '' }}">
@if ($inApp)
    @include('partials.shell')
@else
<header class="nav">
    <a class="brand" href="{{ route('home') }}"><i>R</i>RAWAT</a>
    <button class="burger" aria-label="Menu" onclick="document.body.classList.toggle('menu')"><span></span><span></span><span></span></button>
    <nav>
        <a href="{{ route('home') }}" @class(['on' => request()->routeIs('home')])>Beranda</a>
        <a href="{{ route('explore') }}" @class(['on' => request()->routeIs('explore')])>Jelajahi</a>
        <a href="{{ route('about') }}" @class(['on' => request()->routeIs('about')])>Tentang</a>
        @auth
            <a class="btn" href="{{ route('dashboard') }}">Akun saya</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Keluar</button></form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a class="btn" href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
</header>
@endif
<main>
    @if ($inApp)<div class="wrap backbar"><a class="btn ghost" href="{{ route('home') }}">← Kembali ke Beranda</a></div>@endif
    @if (session('ok'))<div class="alert ok wrap">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="alert bad wrap">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>
@if (! $inApp)
<footer>
    <svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0 45C240 95 480 0 720 30s480 75 720 15V90H0Z"/></svg>
    <div class="marquee" aria-hidden="true"><div>@for ($i = 0; $i < 2; $i++)@foreach (\App\Models\Category::orderBy('id')->pluck('name') as $n)<span>{{ $n }}</span>@endforeach @endfor</div></div>
    <div class="wrap footcta reveal"><h2>Rumah butuh dirawat?<br><em>Kami bantu carikan.</em></h2><a class="btn gold" href="{{ route('explore') }}">Cari jasa sekarang</a></div>
    <div class="wrap cols">
        <div class="reveal"><b class="brand"><i>R</i>RAWAT</b><p>Jasa kunjungan, penyewaan, dan sesi dalam satu tempat. Dimulai dari Surakarta.</p></div>
        <div class="reveal"><b>Jelajahi</b>@foreach (\App\Models\Category::TYPES as $k => $v)<a href="{{ route('explore', ['type' => $k]) }}">{{ $v }}</a>@endforeach</div>
        <div class="reveal"><b>Bantuan</b><a href="{{ route('review') }}">Kirim ulasan</a><a href="{{ route('password.help') }}">Lupa kata sandi</a></div>
        <div class="reveal"><b>RAWAT</b><a href="{{ route('about') }}">Tentang</a><a href="{{ route('providers') }}">Daftar penyedia</a></div>
    </div>
    <div class="wrap fine between"><span>© {{ date('Y') }} RAWAT. Pembayaran langsung ke penyedia. Versi uji coba: sebagian profil dan ulasan adalah contoh.</span><a href="#" class="up" aria-label="Kembali ke atas">↑</a></div>
</footer>
@endif
<script src="{{ asset('js/ui.js') }}"></script>
@stack('scripts')
</body>
</html>
