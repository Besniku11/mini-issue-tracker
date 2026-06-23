<article class="comment-item">
    <div>
        <strong>{{ $comment->author_name }}</strong>
        <span class="muted">{{ $comment->created_at->diffForHumans() }}</span>
    </div>
    <p>{{ $comment->body }}</p>
</article>
