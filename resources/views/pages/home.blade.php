@extends('layouts.app')
@section('content')
<section class="hero">
    <div class="bg" id="slides" data-slides='@json(\App\Support\Slides::all())'><div class="slide on" style="background-image:url('{{ \App\Support\Photo::url('hero') }}')"></div></div>
    <div class="wrap">
        <span class="eyebrow">Jasa rumah · Kota Surakarta</span>
        <h1>Rumah terawat,<br>hati ikut <mark>tenang.</mark></h1>
        <p>Cari teknisi dan jasa bersih di dekat Anda, pilih jam yang kosong, dan setujui estimasi sebelum dikerjakan.</p>
        <form class="search" action="{{ route('explore') }}">
            <input name="q" placeholder="Cuci AC, pipa bocor, atap…" aria-label="Cari jasa">
            <select name="district" aria-label="Kecamatan"><option value="">Semua kecamatan</option>@foreach (\App\Models\Business::DISTRICTS as $d)<option>{{ $d }}</option>@endforeach</select>
            <button class="btn gold">Cari jasa</button>
        </form>
    </div>
</section>
<section class="wrap stats lift">@foreach ($stats as $label => $value)<div><b data-count="{{ $value }}">{{ $value }}</b>{{ $label }}</div>@endforeach</section>
<section class="wrap">
    <h2 class="reveal">Mau dibantu apa hari ini?</h2>
    <div class="typetabs reveal" role="tablist"><button type="button" class="on" data-type="">Semua</button>@foreach (\App\Models\Category::TYPES as $k => $v)<button type="button" data-type="{{ $k }}">{{ $v }}</button>@endforeach</div>
    <div class="carousel"><button type="button" class="arrow prev" aria-label="Geser kiri">‹</button><div class="tiles" id="rail">@foreach ($categories as $c)
        <a class="tile reveal" data-type="{{ $c->booking_type }}" style="transition-delay:{{ ($loop->index % 6) * 60 }}ms" href="{{ route('explore', ['category' => $c->slug]) }}">
            @if ($img = \App\Support\Photo::url($c->slug))<img src="{{ $img }}" alt="" loading="lazy">@endif
            <span>{{ $c->name }} →</span>
        </a>@endforeach
    </div>
    <button type="button" class="arrow next" aria-label="Geser kanan">›</button></div>
    <div class="between head"><h2>Paling banyak diulas</h2><a href="{{ route('explore') }}">Lihat semua →</a></div>
    <div class="grid four">@foreach ($featured as $i) @include('partials.card', ['i' => $i]) @endforeach</div>
</section>
<section class="band"><div class="wrap">
    <h2 class="reveal">Tiga langkah, tanpa tawar-menawar di belakang</h2>
    <div class="grid">@foreach (['Pilih & pesan' => 'Lihat jadwal kosong lalu kirim permintaan.', 'Setujui estimasi' => 'Pekerjaan baru dimulai setelah Anda setuju.', 'Selesai & ulas' => 'Bayar langsung, lalu bagikan pengalaman.'] as $t => $d)
        <div class="step reveal"><b>{{ $loop->iteration }}</b><h3>{{ $t }}</h3><p>{{ $d }}</p></div>@endforeach
    </div>
</div></section>
<section class="wrap">
    <h2 class="reveal" id="ulasan">Cerita pelanggan</h2>
    @if ($reviewCount)<p class="summary">@include('partials.stars', ['rating' => $reviewAvg]) <b>{{ number_format($reviewAvg, 1, ',', '.') }}</b> dari 5, berdasarkan {{ $reviewCount }} ulasan</p>@else<p>Belum ada ulasan.</p>@endif
    <div class="rvwrap"><button type="button" class="arrow prev" data-scroll="-1" aria-label="Ulasan sebelumnya">‹</button>
        <div class="rvrail">@foreach ($testimonials as $r) @include('partials.review') @endforeach</div>
    <button type="button" class="arrow next" data-scroll="1" aria-label="Ulasan berikutnya">›</button></div>
    <div class="cta reveal"><div><h2>Punya usaha jasa di Solo?</h2><p>Daftarkan, atur jadwal, dan terima pesanan.</p></div><a class="btn gold" href="{{ route('register', ['role' => 'provider']) }}">Gabung sebagai penyedia</a></div>
</section>
@endsection
