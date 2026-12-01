@props(['comment'])

<li class="comment">
    <span class="comment-avatar" aria-hidden="true">{{ $comment->initials }}</span>
    <div class="comment-body">
        <div class="comment-byline"><strong>{{ $comment->author_name }}</strong><span>{{ $comment->posted_label }}</span></div>
        <p>{{ $comment->body }}</p>
        <details class="comment-reply"><summary>Reply<span class="sr-only"> to {{ $comment->author_name }}</span></summary>
            <x-comments.composer :label="'Reply to '.$comment->author_name" button="Post reply" />
        </details>
        @if ($comment->relationLoaded('replies') && $comment->replies->isNotEmpty())
            <ol class="comment-replies" aria-label="Replies">
                @foreach ($comment->replies as $reply)
                    <x-comments.comment :comment="$reply" />
                @endforeach
            </ol>
        @endif
    </div>
</li>
