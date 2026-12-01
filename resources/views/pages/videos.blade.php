<x-layouts.site title="Waihenya Briefs | Jacqueline Wanjiku Waihenya" description="Waihenya Briefs: videos from Jacqueline Wanjiku Waihenya on justice, leadership and the journey towards stronger institutions." body-class="editorial-site briefs-site" current="videos">
      <section class="briefs-intro">
        <div class="briefs-inner">
          <div class="section-label"><span class="label-dash"></span> WATCH &amp; LISTEN</div>
          <div class="briefs-heading"><h1>Waihenya<br /><em>Briefs.</em></h1><p>Ideas, experiences and conversations on the journey towards sustainable justice.</p></div>
          <div class="briefs-intro-bottom"><span>VOICES FOR JUSTICE</span><span>JACQUELINE WANJIKU WAIHENYA</span></div>
        </div>
      </section>
      <section class="briefs-collection" aria-labelledby="videos-heading">
        <div class="briefs-inner">
          <div class="briefs-section-heading"><div><p class="briefs-kicker">THE VIDEO COLLECTION</p><h2 id="videos-heading">Watch the briefs</h2></div></div>

          <form class="collection-search" role="search" aria-label="Search videos" data-item="video" hidden>
            <label class="sr-only" for="collection-query">Search videos</label>
            <div class="collection-search-field">
              <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
              <input id="collection-query" type="search" name="q" placeholder="Search videos" />
              <button type="reset" hidden>Clear</button>
            </div>
            <span class="collection-count" role="status">{{ $videos->count() }} {{ Str::plural('video', $videos->count()) }}</span>
          </form>
          <div class="briefs-list">
            @foreach ($videos as $video)
            <article class="brief-card">
              <div class="brief-player"><x-videos.player :video="$video" /></div>
              <div class="brief-description"><p class="briefs-kicker">{{ $video->category }}@if ($video->duration_label) <span>·</span> {{ $video->duration_label }}@endif</p><h3>{{ $video->title }}</h3>@if ($video->description)<p>{{ $video->description }}</p>@endif<div class="brief-author">JACQUELINE WANJIKU WAIHENYA<br /><span>ADVOCATE OF THE HIGH COURT OF KENYA</span></div>
                <div class="brief-actions">
                  <button type="button" class="brief-comments" aria-expanded="false" aria-controls="discussion-{{ $video->slug }}">
                    <span class="brief-comment-icon">
                      <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 14a3 3 0 0 1-3 3H9l-6 4V6a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3z"/></svg>
                      <sup class="brief-comment-count"></sup>
                    </span>
                    Comments<span class="sr-only"> on {{ $video->title }}</span></button>
                  <button type="button" disabled>
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3m-4 4 4-4 4 4M5 13v7h14v-7"/></svg>
                    Share<span class="sr-only"> {{ $video->title }}</span></button>
                </div>
              </div>
              <x-comments.discussion :comments="$video->commentThreads" :count="$video->approved_comments_count" :slug="$video->slug" heading="h4" collapsible />
            </article>
            @endforeach
          </div>
          <div class="briefs-explore"><p>Continue the conversation.</p><a href="{{ route('blogs.index') }}">Explore Waihenya Tidbits</a></div>
        </div>
      </section>
    
</x-layouts.site>
