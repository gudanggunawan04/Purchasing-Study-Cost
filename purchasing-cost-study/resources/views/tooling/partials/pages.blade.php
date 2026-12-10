@if($pages->hasPages())
<nav class="pager" aria-label="Halaman hasil">
    @if($pages->previousPageUrl()) <a href="{{ $pages->previousPageUrl() }}">← Sebelumnya</a> @endif
    <span>Halaman {{ $pages->currentPage() }} dari {{ $pages->lastPage() }}</span>
    @if($pages->nextPageUrl()) <a href="{{ $pages->nextPageUrl() }}">Berikutnya →</a> @endif
</nav>
@endif
