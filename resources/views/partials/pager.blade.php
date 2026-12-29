@if ($paginator->hasPages())
<nav class="pager" aria-label="Halaman">
    @if ($paginator->onFirstPage())<span class="btn ghost off">← Sebelumnya</span>@else<a class="btn ghost" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Sebelumnya</a>@endif
    <b>Halaman {{ $paginator->currentPage() }}</b>
    @if ($paginator->hasMorePages())<a class="btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya →</a>@else<span class="btn ghost off">Berikutnya →</span>@endif
</nav>
@endif
