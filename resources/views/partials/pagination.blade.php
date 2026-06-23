@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        <div>
            @if ($paginator->previousPageUrl())
                <a href="{{ $paginator->previousPageUrl() }}">Previous</a>
            @else
                <span>Previous</span>
            @endif
        </div>

        <small>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</small>

        <div>
            @if ($paginator->nextPageUrl())
                <a href="{{ $paginator->nextPageUrl() }}">Next</a>
            @else
                <span>Next</span>
            @endif
        </div>
    </nav>
@endif
