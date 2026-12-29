@php
    $user = auth()->user();
    $menu = match ($user->role) {
        'admin' => [
            ['▦', 'Ringkasan', route('admin.index', 'summary')], ['⌂', 'Penyedia', route('admin.index', 'businesses')],
            ['☺', 'Pengguna', route('admin.index', 'users')], ['✦', 'Layanan', route('admin.index', 'services')],
            ['❖', 'Kategori', route('admin.index', 'categories')], ['◎', 'Kota', route('admin.index', 'cities')],
            ['★', 'Ulasan', route('admin.index', 'reviews')], ['⚑', 'Laporan', route('admin.index', 'reports')],
        ],
        'provider' => [
            ['▤', 'Pesanan', route('dashboard')], ['✉', 'Chat', route('chat.index')],
            ['★', 'Ulasan', route('my.reviews')], ['⌂', 'Toko saya', route('shop')],
        ],
        default => [
            ['▤', 'Pesanan', route('dashboard')], ['✉', 'Chat', route('chat.index')],
            ['★', 'Ulasan', route('my.reviews')],
        ],
    };
    $unread = $user->role === 'admin' ? 0 : \App\Models\Message::unread($user);
    $menu[] = ['⚙', 'Akun', route('account')];
    $title = ['admin' => 'Admin', 'provider' => 'Penyedia Jasa', 'customer' => 'Pelanggan'][$user->role];
@endphp
<div class="topbar">
    <a class="brand" href="{{ route('dashboard') }}"><i>R</i>RAWAT</a>
    <span class="role">{{ $title }}</span>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn out">Keluar</button></form>
</div>
<aside class="side">
    <a class="brand" href="{{ route('dashboard') }}"><i>R</i>RAWAT</a>
    <div class="who"><span>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><div><b>{{ $user->name }}</b><small>{{ $title }}</small></div></div>
    <nav>@foreach ($menu as [$icon, $label, $url])<a href="{{ $url }}" @class(['on' => url()->current() === $url])><i>{{ $icon }}</i>{{ $label }}@if ($label === 'Chat' && $unread)<em class="dot">{{ $unread }}</em>@endif</a>@endforeach</nav>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn out">Keluar</button></form>
</aside>
