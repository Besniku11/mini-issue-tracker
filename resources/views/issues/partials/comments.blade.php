@if ($comments->count())
    <div id="comment-list" class="comment-list">
        @foreach ($comments as $comment)
            @include('issues.partials.comment', ['comment' => $comment])
        @endforeach
    </div>

    @if ($comments->hasPages())
        <nav class="ajax-pagination" aria-label="Comment pages">
            @if ($comments->previousPageUrl())
                <a href="{{ $comments->previousPageUrl() }}">Previous</a>
            @else
                <span>Previous</span>
            @endif

            <small>Page {{ $comments->currentPage() }} of {{ $comments->lastPage() }}</small>

            @if ($comments->nextPageUrl())
                <a href="{{ $comments->nextPageUrl() }}">Next</a>
            @else
                <span>Next</span>
            @endif
        </nav>
    @endif
@else
    <div class="empty-state small">
        <h2>No comments yet</h2>
        <p>Add the first comment for this issue.</p>
    </div>
@endif
