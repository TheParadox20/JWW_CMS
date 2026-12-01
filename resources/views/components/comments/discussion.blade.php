@props([
    'commentable',
    'comments',
    'count',
    'heading' => 'h2',
    'collapsible' => false,
])

@php
    $discussionKey = $commentable->discussionKey();
    $slug = $commentable->slug;
    $action = $commentable instanceof \App\Models\Article
        ? route('blog.comments.store', $commentable)
        : route('videos.comments.store', $commentable);
    $justPosted = session('comment_posted_on') === $discussionKey;
    $isHidden = $collapsible && ! $justPosted && ! str_starts_with((string) old('form'), "comment-form-{$discussionKey}");
@endphp

<section class="discussion" @if ($collapsible) id="discussion-{{ $slug }}" @endif aria-labelledby="comments-{{ $slug }}" @if ($isHidden) hidden @endif>
    <header class="discussion-header">
        <{{ $heading }} id="comments-{{ $slug }}">Comments <span>({{ $count }})</span></{{ $heading }}>
    </header>
    @if ($justPosted)
        <p class="comment-notice" role="status">Thank you. Your comment has been posted.</p>
    @endif
    <x-comments.composer :action="$action" :form-key="'comment-form-'.$discussionKey" label="Write a comment…" button="Post comment" />
    <ol class="comment-list">
        @foreach ($comments as $comment)
            <x-comments.comment :comment="$comment" :action="$action" :discussion-key="$discussionKey" />
        @endforeach
    </ol>
</section>
