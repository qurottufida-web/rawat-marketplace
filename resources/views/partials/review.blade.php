<article class="card rv">
    <header><span class="ava">{{ mb_substr($r->name, 0, 1) }}</span><div><b>{{ $r->name }}</b><small>{{ $r->business->name }}</small></div></header>
    <div>@include('partials.stars', ['rating' => $r->rating])</div>
    <p title="{{ $r->comment }}">{{ $r->comment }}</p>
    <button type="button" class="love" data-like="{{ url('api/reviews/'.$r->id.'/like') }}" aria-label="Suka ulasan ini">♥ <span>{{ $r->likes }}</span></button>
</article>
