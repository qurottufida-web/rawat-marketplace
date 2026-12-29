@extends('layouts.app')
@section('title', 'Chat')
@section('content')
<section class="wrap narrow"><div class="dashhead"><span class="eyebrow">Pesan</span><h1>Chat</h1><p>{{ $me->role === 'provider' ? 'Pertanyaan dari pelanggan.' : 'Percakapanmu dengan penyedia jasa.' }}</p></div>
@forelse ($threads as $list)
    @php($last = $list->first())
    @php($new = $list->where('sender_id', '!=', $me->id)->whereNull('read_at')->count())
    <a class="card pad row" href="{{ route('chat.show', [$last->business_id, $last->customer_id]) }}">
        <span><b>{{ $me->role === 'provider' ? $last->customer->name : $last->business->name }}</b><small>{{ \Illuminate\Support\Str::limit($last->body, 70) }}</small></span>
        @if ($new)<span class="badge count">{{ $new }} baru</span>@else<small>{{ $last->created_at->format('d/m H:i') }}</small>@endif
    </a>
@empty
    <div class="card pad"><p>Belum ada percakapan.</p>@if ($me->role === 'customer')<a class="btn" href="{{ route('explore') }}">Cari penyedia lalu tekan "Chat"</a>@endif</div>
@endforelse
</section>
@endsection
