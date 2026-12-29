<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#6e1f35">
    <title>@yield('title') — RAWAT</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,650&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rawat.css') }}?v=3">
</head>
<body class="auth">
<aside class="auth-side" style="--photo:url('{{ \App\Support\Photo::url('hero') }}')">
    <a class="logo" href="{{ route('home') }}">R</a>
    <h1>RAWAT</h1>
    <b>Kota Surakarta</b>
    <p>Marketplace jasa perawatan & perbaikan rumah</p>
    <div class="lines"><i></i><i></i><i></i></div>
    <button type="button" class="tour" data-slide="1">▶ Lihat tutorial cara pakai RAWAT</button>
</aside>
<main class="auth-main">
    <div class="slider" id="slider">
        <section><div class="box">
            @if (session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
            @if ($errors->any())<div class="alert bad">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
            @yield('content')
        </div></section>
        <section><div class="box">
            <h2>Cara pakai RAWAT</h2>
            <ol class="steps">
                <li><b>Cari jasa</b><span>Pilih kategori atau kecamatan di halaman Jelajahi.</span></li>
                <li><b>Pilih jadwal</b><span>Masuk sebagai customer, pilih jam yang kosong.</span></li>
                <li><b>Setujui estimasi</b><span>Penyedia mengirim biaya, Anda yang memutuskan.</span></li>
                <li><b>Selesai dan ulas</b><span>Bayar langsung, lalu beri ulasan.</span></li>
            </ol>
            <button type="button" class="btn wide" data-slide="0">Kembali</button>
        </div></section>
    </div>
    <div class="dots"><button data-slide="0" class="on" aria-label="Formulir"></button><button data-slide="1" aria-label="Tutorial"></button></div>
    <button type="button" class="swipe" data-slide="1">Geser untuk tutorial ›</button>
</main>
<script src="{{ asset('js/ui.js') }}"></script>
</body>
</html>
