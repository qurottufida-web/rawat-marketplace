@extends('layouts.app')
@section('title', 'Chat')
@section('content')
<section class="wrap narrow chatpage">
    <div class="between"><h2>{{ auth()->id() === $customer->id ? $business->name : $customer->name }}</h2><a class="btn ghost" href="{{ route('chat.index') }}">Semua chat</a></div>
    <div id="chat" class="chatbox" data-url="{{ route('chat.poll', [$business->id, $customer->id]) }}" data-messages='@json($messages)'></div>
    <form id="send" class="chatform" method="post" action="{{ route('chat.send', [$business->id, $customer->id]) }}">@csrf
        <input name="body" required maxlength="1000" placeholder="Tulis pesan…" autocomplete="off" aria-label="Tulis pesan">
        <button class="btn">Kirim</button>
    </form>
</section>
@endsection
@push('scripts')<script src="{{ asset('js/chat.js') }}"></script>@endpush
