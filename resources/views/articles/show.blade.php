@php
    $isOpenLetter = $article->isOpenLetter();
@endphp

<x-layouts.site :title="$article->page_title" :description="$article->meta_description ?? $article->subtitle" body-class="editorial-site" current="blog" :share-title="$article->title" share-type="article" :published-at="$article->published_at" :canonical-url="route('blog.show', $article)">
    <div class="article-bar"><a href="{{ route('blogs.index') }}">All blog articles</a>@if ($article->pdfAsset)<a href="{{ $article->pdfAsset->url }}" target="_blank" rel="noopener">Read original PDF</a>@endif<x-share-button class="article-share" :url="route('blog.show', $article)" :title="$article->title" :text="$article->subtitle" label="this article" /></div>

    <div class="paper-stack">
        @foreach ($article->body_pages as $page)
            <{{ $isOpenLetter ? 'section' : 'article' }} class="paper-page" @if ($isOpenLetter) aria-label="Open letter page {{ $loop->iteration }}" @endif>
                <x-articles.running-head :article="$article" />
                @if ($loop->first)
                    <div class="paper-title"><h1>{{ $article->title }}</h1><p class="paper-subtitle">{{ $article->subtitle }}</p>@if ($article->deck)<p class="paper-deck">{{ $article->deck }}</p>@endif<p class="paper-author">{{ $article->byline }}</p></div>
                @endif
                <div class="paper-columns"><div>{!! $page['left'] !!}</div><div>{!! $page['right'] !!}</div></div>
                <div class="paper-footer"><span>{{ $article->type->footerLabel() }}</span><span>JUSTICE · SERVICE · COURAGE</span>@if ($isOpenLetter)<span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>@endif</div>
            </{{ $isOpenLetter ? 'section' : 'article' }}>
        @endforeach
    </div>

    <x-comments.discussion :commentable="$article" :comments="$article->commentThreads" :count="$article->approved_comments_count" />

    @if ($isOpenLetter)
        <div class="article-end"><span>THE BLOG / OPEN LETTER</span><a href="{{ route('blogs.index') }}">Return to the blog</a></div>
    @else
        <div class="article-end"><a href="{{ route('blogs.index') }}">All blog articles</a><a href="{{ route('home') }}">Back to home</a></div>
    @endif
</x-layouts.site>
