@props([
    'comments',
    'count',
    'slug',
    'heading' => 'h2',
    'collapsible' => false,
])

<section class="discussion" @if ($collapsible) id="discussion-{{ $slug }}" @endif aria-labelledby="comments-{{ $slug }}" @if ($collapsible) hidden @endif>
    <header class="discussion-header">
        <{{ $heading }} id="comments-{{ $slug }}">Comments <span>({{ $count }})</span></{{ $heading }}>
        <span class="discussion-preview">Sample discussion</span>
    </header>
    <x-comments.composer label="Write a comment…" button="Post comment" />
    <ol class="comment-list">
        @foreach ($comments as $comment)
            <x-comments.comment :comment="$comment" />
        @endforeach
    </ol>
</section>
