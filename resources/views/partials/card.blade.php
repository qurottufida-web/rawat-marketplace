<a class="card biz reveal" href="{{ $i['url'] }}">
    <figure data-initial="{{ mb_substr($i['category'], 0, 1) }}">
        @if ($i['photo'])<img src="{{ $i['photo'] }}" alt="Ilustrasi {{ $i['category'] }}" loading="lazy" onerror="this.remove()">@endif
        <em>{{ $i['category'] }}</em>
    </figure>
    <div>
        <h3>{{ $i['name'] }}</h3>
        <small>{{ $i['district'] ? $i['district'].', ' : '' }}{{ $i['city'] }}</small>
        <p class="meta">
            <span>@if ($i['rating'])<b class="star">★</b> {{ $i['rating'] }} ({{ $i['reviews_count'] }})@else Baru @endif</span>
            @if ($i['price_from'])<span>mulai <b>Rp{{ number_format($i['price_from'], 0, ',', '.') }}</b></span>@endif
        </p>
        @unless ($i['is_demo'])<span class="badge">Terverifikasi</span>@endunless
    </div>
</a>
