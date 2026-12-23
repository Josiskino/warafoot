@if ($paginator->hasPages())
    <nav class="pager" aria-label="Pages">
        @if ($paginator->onFirstPage())
            <span class="btn btn-line is-off">Plus récentes</span>
        @else
            <a class="btn btn-line" href="{{ $paginator->previousPageUrl() }}" rel="prev">Plus récentes</a>
        @endif
        <span>Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="btn btn-line" href="{{ $paginator->nextPageUrl() }}" rel="next">Plus anciennes</a>
        @else
            <span class="btn btn-line is-off">Plus anciennes</span>
        @endif
    </nav>
@endif
