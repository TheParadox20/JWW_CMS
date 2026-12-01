<x-layouts.site title="Waihenya Tidbits | Jacqueline Wanjiku Waihenya" description="Perspectives on justice, leadership and institutions from Jacqueline Wanjiku Waihenya." body-class="editorial-site" current="blogs">
<section class="journal-intro"><div class="journal-intro-inner"><div class="section-label"><span class="label-dash"></span> IDEAS THAT MOVE US FORWARD</div><div class="journal-heading"><h1>Waihenya <em>Tidbits.</em></h1><p>Thoughts on justice, leadership and the institutions that shape our shared future.</p></div><div class="journal-intro-bottom"><span>INSIGHTS &amp; PERSPECTIVES</span><span>JACQUELINE WANJIKU WAIHENYA</span></div></div></section><section class="journal-listing"><div class="journal-listing-inner"><div class="journal-section-heading"><div><span class="journal-kicker">THE LATEST WRITING</span><h2>From the blog</h2></div></div>
          <form class="collection-search" role="search" aria-label="Search articles" data-item="article" hidden>
            <label class="sr-only" for="collection-query">Search articles</label>
            <div class="collection-search-field">
              <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
              <input id="collection-query" type="search" name="q" placeholder="Search articles" />
              <button type="reset" hidden>Clear</button>
            </div>
            <span class="collection-count" role="status">{{ $total }} {{ Str::plural('article', $total) }}</span>
          </form>
@if ($featured)
<article class="feature-article"><div class="feature-meta"><span>{{ $featured->category }}</span><time datetime="{{ $featured->published_at->toDateString() }}">{{ Str::upper($featured->published_at->format('j F Y')) }}</time></div><div class="feature-main"><div><p class="feature-overline">{{ $featured->feature_overline ?? $featured->category }}</p><h3><a href="{{ route('blog.show', $featured) }}">{!! $featured->feature_heading ?? e($featured->title) !!}</a></h3><p class="feature-excerpt">{{ $featured->excerpt ?? $featured->subtitle }}</p><a class="read-article" href="{{ route('blog.show', $featured) }}">{{ $featured->isOpenLetter() ? 'Read the open letter' : 'Read article' }}</a></div><div class="feature-art" aria-hidden="true"><span>BLOG / {{ $featured->category }}</span><strong>Justice<br /><em>in focus.</em></strong><small>JACQUELINE WANJIKU WAIHENYA</small></div></div><div class="feature-byline">BY JACQUELINE WANJIKU WAIHENYA <span>ADVOCATE OF THE HIGH COURT OF KENYA</span></div></article>
@endif
<div class="journal-more">
@foreach ($articles as $article)
<article class="journal-entry"><div><span class="journal-kicker">{{ $article->category }}</span><h3><a href="{{ route('blog.show', $article) }}">{{ $article->title }}</a></h3><p>{{ $article->subtitle }}</p></div><a class="read-article" href="{{ route('blog.show', $article) }}">Read article <span class="sr-only">: {{ $article->title }}</span></a></article>
@endforeach
</div><div class="journal-note"><span>✳</span><p>Thoughtful perspectives for a future built on justice, service and courage.</p></div></div></section>
</x-layouts.site>
