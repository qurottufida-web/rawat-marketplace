@extends('layouts.app')
@section('title', $b->name)
@section('content')
<section class="wrap split detail">
    <div>
        @php($img = $b->photo ? asset($b->photo) : \App\Support\Photo::url($b->category->slug))
        <figure class="cover" data-initial="{{ mb_substr($b->category->name, 0, 1) }}">@if ($img)<img src="{{ $img }}" alt="Foto {{ $b->category->name }}" onerror="this.remove()">@endif</figure>
        <span class="eyebrow">{{ $b->category->name }} · {{ $b->city->name }}</span>
        <h1>{{ $b->name }}</h1>
        @unless ($b->is_demo)<span class="badge">Terverifikasi</span>@endunless
        <p>{{ $b->description }}</p>
        <p>{{ $b->address }} · {{ substr($b->open_time, 0, 5) }}–{{ substr($b->close_time, 0, 5) }}</p>
        @if ($b->is_demo)
            <p class="note">Profil contoh: nomor WhatsApp belum diisi. Ulasannya juga contoh.</p>
        @else
            <a class="btn" target="_blank" rel="noopener" href="{{ $b->whatsappUrl() }}">Hubungi via WhatsApp</a>
        @endif
        @guest<a class="btn ghost" href="{{ route('login') }}">✉ Masuk untuk chat penyedia</a>
        @else @if (auth()->user()->role === 'customer')<a class="btn ghost" href="{{ route('chat.show', [$b->id, auth()->id()]) }}">✉ Chat penyedia</a>@endif @endguest
        <h2>Layanan</h2>
        @foreach ($b->services as $s)
            <div class="row"><span><b>{{ $s->name }}</b><small>{{ $s->type() === 'rental' ? 'Stok '.$s->stock.' unit' : ($s->type() === 'session' ? 'Durasi dipilih 1–8 jam' : $s->duration_minutes.' menit') }} {{ $s->description }}</small></span><b>Rp{{ number_format($s->price, 0, ',', '.') }}{{ $s->unit() }}</b></div>
        @endforeach
        <h2>Lokasi</h2>
        @php($pos = $b->latitude.','.$b->longitude)
        <iframe class="gmap" id="gmap" title="Lokasi {{ $b->name }} di Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" data-base="https://maps.google.com/maps?q={{ $pos }}&z=18&hl=id&output=embed" src="https://maps.google.com/maps?q={{ $pos }}&z=18&hl=id&output=embed"></iframe>
        <div class="actions maplinks">
            <button type="button" class="btn ghost" id="sat">Tampilan satelit</button>
            <a class="btn ghost" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ $pos }}">Buka di Google Maps</a>
            <a class="btn ghost" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination={{ $pos }}">Rute</a>
            <a class="btn ghost" target="_blank" rel="noopener" href="https://www.google.com/maps/@?api=1&map_action=pano&viewpoint={{ $pos }}">Street View</a>
        </div>
        <h2>Ulasan</h2>
        @forelse ($reviews as $r) @include('partials.review')
        @empty <p>Belum ada ulasan.</p> @endforelse
        <details><summary>Laporkan penyedia</summary>
            <form method="post" action="{{ route('business.report', $b->slug) }}" class="form">@csrf
                <textarea name="reason" required minlength="10" maxlength="500"></textarea>
                <input name="website" class="hp" tabindex="-1" autocomplete="off"><button class="btn">Kirim laporan</button>
            </form>
        </details>
    </div>
    <aside class="booking" id="pesan">
        <h2>Pesan jadwal</h2>
        @guest <p>Masuk sebagai customer untuk membuat pesanan.</p><a class="btn gold" href="{{ route('login') }}">Masuk untuk memesan</a>
        @else
            @if (auth()->user()->role !== 'customer') <p>Pemesanan hanya untuk akun customer.</p>
            @else
                @php($type = $b->category->booking_type)
                <p class="badge">{{ \App\Models\Category::TYPES[$type] }}</p>
                <form method="post" action="{{ route('bookings.store') }}" class="form" id="book" data-type="{{ $type }}" data-api="{{ url('api/businesses/'.$b->slug.'/slots') }}">@csrf
                    <label>{{ $type === 'rental' ? 'Barang' : 'Layanan' }}<select name="service_id" required>@foreach ($b->services as $s)<option value="{{ $s->id }}" data-price="{{ $s->price }}">{{ $s->name }}</option>@endforeach</select></label>
                    @if ($type === 'rental')
                        <div class="pair">
                            <label>Mulai sewa<input type="date" name="start_date" required min="{{ now()->toDateString() }}" max="{{ now()->addDays(60)->toDateString() }}" value="{{ old('start_date') }}"></label>
                            <label>Kembali<input type="date" name="end_date" required min="{{ now()->toDateString() }}" max="{{ now()->addDays(60)->toDateString() }}" value="{{ old('end_date') }}"></label>
                        </div>
                        <label>Jumlah barang<input type="number" name="quantity" min="1" max="50" required value="{{ old('quantity', 1) }}"></label>
                        <p class="note" id="stock">Pilih tanggal untuk melihat stok.</p>
                    @else
                        @if ($type === 'session')<label>Durasi<select name="hours">@for ($h = 1; $h <= 8; $h++)<option value="{{ $h }}" @selected(old('hours') == $h)>{{ $h }} jam</option>@endfor</select></label>@endif
                        <label>Tanggal<input type="date" name="date" required min="{{ now()->toDateString() }}" max="{{ now()->addDays(60)->toDateString() }}" value="{{ old('date') }}"></label>
                        <input type="hidden" name="time">
                        <div id="slots" class="slots">Pilih tanggal untuk melihat jam.</div>
                    @endif
                    @if ($type === 'visit')<label>Jenis keluhan<input name="issue" required minlength="5" maxlength="150" value="{{ old('issue') }}" placeholder="Contoh: AC tidak dingin"></label>@endif
                    <label>{{ $type === 'rental' ? 'Alamat antar / pemakaian' : 'Alamat' }}<textarea name="address" required minlength="10" maxlength="255">{{ old('address') }}</textarea></label>
                    <label>Catatan<textarea name="notes" maxlength="500">{{ old('notes') }}</textarea></label>
                    <div class="total">Perkiraan awal <b id="total">–</b></div>
                    <button class="btn gold wide">Kirim permintaan</button>
                </form>
            @endif
        @endguest
    </aside>
</section>
<a class="fab btn gold" href="#pesan">Pesan sekarang</a>
@endsection
@push('scripts')
<script src="{{ asset('js/business.js') }}"></script>
@endpush
