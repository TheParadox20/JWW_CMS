@php
    $isOpenLetter = $article->isOpenLetter();
@endphp

<x-layouts.site :title="$article->page_title" :description="$article->meta_description ?? $article->subtitle" body-class="editorial-site" current="blog">
    <div class="article-bar"><a href="{{ route('blogs.index') }}">All blog articles</a>@if ($article->pdfAsset)<a href="{{ $article->pdfAsset->url }}" target="_blank" rel="noopener">Read original PDF</a>@endif<button type="button" class="article-share" aria-label="Share article" disabled>
        <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3m-4 4 4-4 4 4M5 13v7h14v-7"/></svg>Share
    </button></div>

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

    <x-comments.discussion :comments="$article->commentThreads" :count="$article->approved_comments_count" :slug="$article->slug" />

    @if ($isOpenLetter)
        <div class="article-end"><span>THE BLOG / OPEN LETTER</span><a href="{{ route('blogs.index') }}">Return to the blog</a></div>
    @else
        <div class="article-end"><a href="{{ route('blogs.index') }}">All blog articles</a><a href="{{ route('home') }}">Back to home</a></div>
    @endif
</x-layouts.site>
