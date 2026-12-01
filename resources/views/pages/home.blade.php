<x-layouts.site title="Jacqueline Wanjiku Waihenya | Advancing Sustainable Justice" description="Jacqueline Wanjiku Waihenya — Advocate of the High Court of Kenya, Chartered Arbitrator, Chartered Mediator and Governance Expert. Advancing sustainable justice." current="home">
      <section class="hero" aria-labelledby="hero-title">
        <div class="hero-background-word" aria-hidden="true">JUSTICE</div>
        <div class="hero-topline"><span>ADVOCATE. ARBITRATOR. MEDIATOR.</span><span>NAIROBI, KENYA</span></div>
        <div class="hero-content">
          <div class="hero-copy">
            <p class="eyebrow"><span></span> A VOICE FOR SUSTAINABLE JUSTICE</p>
            <h1 id="hero-title">Justice that<br /><em>builds</em> trust<span class="red">.</span></h1>
            <p class="hero-description">Advancing principled leadership, stronger institutions and a more accessible future for justice.</p>
            <a class="button button-red" href="#about">Discover Jacqueline</a>
          </div>
          <div class="portrait-wrap">
            <div class="portrait-halo" aria-hidden="true"></div>
            <div class="portrait-photo"><img src="{{ asset('assets/Jacqueline-Waihenya.png') }}" alt="Jacqueline Wanjiku Waihenya" /></div>
            <div class="hope-poster"><img src="{{ asset('assets/jacqueline-brand-portrait.jpg') }}" alt="HOPE poster featuring an illustration of Jacqueline Wanjiku Waihenya" /></div>
            <div class="portrait-caption"><span class="caption-line"></span><p>JACQUELINE<br /><strong>WANJIKU WAIHENYA</strong></p></div>
          </div>
          <div class="hero-side-note"><span>ADVANCING</span><span>SUSTAINABLE JUSTICE</span></div>
        </div>
        <div class="hero-bottom"><span>LAW &nbsp; / &nbsp; LEADERSHIP &nbsp; / &nbsp; INSTITUTION-BUILDING</span><a href="#about">SCROLL TO EXPLORE</a></div>
      </section>

      <div class="ticker" aria-label="Areas of work"><div><span>JUSTICE</span><b>-</b><span>LEADERSHIP</span><b>-</b><span>GOVERNANCE</span><b>-</b><span>DISPUTE RESOLUTION</span><b>-</b><span>PUBLIC TRUST</span></div></div>
        
      <section class="journey section-wrap" aria-labelledby="journey-title">
            <div class="section-label"><span class="label-dash"></span> MOMENTS ALONG THE WAY</div>
            <div class="journey-heading"><h2 id="journey-title">A journey in <em>pictures.</em></h2><p>Moments of service, conversation and connection.</p></div>
            <div class="journey-carousel" role="region" aria-roledescription="carousel" aria-label="A journey in pictures">
            <div class="journey-gallery" id="journey-gallery" tabindex="0" aria-label="Photographs of Jacqueline's journey">
                @foreach ($galleryPhotos as $photo)
                <figure role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}"><img src="{{ $photo->imageAsset->url }}" alt="{{ $photo->alt ?? $photo->imageAsset->alt }}" width="{{ $photo->imageAsset->width }}" height="{{ $photo->imageAsset->height }}" loading="lazy" decoding="async" /><figcaption><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span> {{ $photo->caption }}</figcaption></figure>
                @endforeach
            </div>
            <div class="journey-controls" aria-label="Photo carousel controls">
                <button class="journey-toggle" type="button" aria-label="Pause automatic photo rotation">Pause</button>
                <div class="journey-navigation"><button class="journey-prev" type="button" aria-label="Previous photograph" aria-controls="journey-gallery">←</button><span class="journey-count" aria-live="off">01–{{ str_pad(min(3, $galleryPhotos->count()), 2, '0', STR_PAD_LEFT) }} / {{ str_pad($galleryPhotos->count(), 2, '0', STR_PAD_LEFT) }}</span><button class="journey-next" type="button" aria-label="Next photograph" aria-controls="journey-gallery">→</button></div>
            </div>
            </div>
        </section>

      <section id="about" class="about section-wrap">
        <div class="section-label"><span class="label-dash"></span> THE PERSON BEHIND THE PURPOSE</div>
        <div class="about-grid">
          <div class="about-introduction"><h2>Strong institutions<br /><em>matter.</em></h2><figure class="about-photo"><img src="{{ asset('assets/journey-legal-practice.webp') }}" alt="Jacqueline wearing legal robes at a formal gathering" width="960" height="640" loading="lazy" decoding="async" /><figcaption>THE JOURNEY IN LAW</figcaption></figure></div>
          <div class="about-copy"><p class="intro">A lifelong commitment to justice, leadership and the institutions that shape our society.</p><p>Jacqueline Wanjiku Waihenya is an Advocate of the High Court of Kenya, Chartered Arbitrator, Chartered Mediator and Governance Expert.</p><p>Her journey across the legal profession, governance institutions and the dispute resolution community has been guided by a belief in building systems people can trust.</p><blockquote class="mission-statement">“I believe that a strong Bar and a strong Bench are mutually reinforcing pillars for the legal profession.”</blockquote><a class="text-link" href="#vision">Explore her vision</a></div>
        </div>
        <div class="credentials"><div><span>THE FOUNDATION</span><strong>Advocate of the High Court of Kenya</strong></div><div><span>THE PRACTICE</span><strong>Chartered Arbitrator &amp; Mediator</strong></div><div><span>THE PURPOSE</span><strong>Governance &amp; institutional leadership</strong></div></div>
      </section>

      <section id="work" class="focus section-wrap">
        <div class="focus-heading"><div><div class="section-label"><span class="label-dash"></span> AREAS OF FOCUS</div><h2>Where purpose<br />meets <em>practice.</em></h2></div><p>Working across disciplines to strengthen the processes, people and institutions entrusted with serving society.</p></div>
        <div class="focus-list">
          @foreach ($focusAreas as $area)
          <article><span class="focus-number" aria-hidden="true">✳</span><h3>{{ $area->title }}</h3><p>{{ $area->description }}</p><span class="focus-symbol">✳</span></article>
          @endforeach
        </div>
        <figure class="focus-photo"><img src="{{ asset('assets/journey-speaking.webp') }}" alt="Jacqueline speaking at a podium" width="1078" height="723" loading="lazy" decoding="async" /><figcaption><span>IN PRACTICE</span><p>Sharing ideas. Strengthening the conversation.</p></figcaption></figure>
      </section>

      <section id="vision" class="vision">
        <div class="section-wrap vision-inner"><div class="section-label"><span class="label-dash"></span> THE BELIEF THAT GUIDES THE WORK</div><div class="quote-mark">“</div><blockquote>Justice is not simply about resolving disputes. It is about creating <em>confidence</em> in the processes, institutions and people entrusted with serving society<span>.</span></blockquote><div class="vision-footer"><div class="quote-credit"><span></span><p>JACQUELINE WANJIKU WAIHENYA<br /><small>ADVANCING SUSTAINABLE JUSTICE</small></p></div><figure class="vision-photo"><img src="{{ asset('assets/journey-vision.webp') }}" alt="Jacqueline speaking into a microphone" width="1400" height="933" loading="lazy" decoding="async" /></figure></div></div>
      </section>

      <section class="home-editorial section-wrap" aria-labelledby="tidbits-title">
        <div class="section-label"><span class="label-dash"></span> INSIGHTS &amp; PERSPECTIVES</div>
        <div class="home-editorial-heading">
          <h2 id="tidbits-title">Waihenya <em>Tidbits.</em></h2>
          <p>Thoughts on justice, leadership and the institutions that shape our shared future.</p>
        </div>
        <div class="video-carousel article-carousel" role="region" aria-roledescription="carousel" aria-label="Waihenya Tidbits articles">
        <div class="video-carousel-track" id="home-article-list" tabindex="0" aria-label="Article slides">
        @foreach ($articles as $article)
        <div class="article-carousel-slide" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}"><article class="home-article paper-page">
          <x-articles.running-head :article="$article" />
          <div class="paper-title">
            <h3><a href="{{ route('blog.show', $article) }}">{{ $article->title }}</a></h3>
            <p class="paper-subtitle">{{ $article->subtitle }}</p>
            @if ($article->deck)
            <p class="paper-deck">{{ $article->deck }}</p>
            @endif
            <p class="paper-author">{{ $article->byline }}</p>
          </div>
          <div class="paper-columns">
            <div>{!! $article->teaser_left !!}</div>
            <div>{!! $article->teaser_right !!}</div>
          </div>
          <a class="home-read-article" href="{{ route('blog.show', $article) }}">{{ $article->isOpenLetter() ? 'Continue reading the open letter' : 'Continue reading' }} <span aria-hidden="true">↗</span></a>
        </article></div>
        @endforeach
        </div>
        <div class="video-carousel-controls" aria-label="Article navigation">
          <button type="button" class="video-carousel-prev" aria-label="Previous article" aria-controls="home-article-list">←</button>
          <span class="video-carousel-count" aria-live="polite">01 / {{ str_pad($articles->count(), 2, '0', STR_PAD_LEFT) }}</span>
          <button type="button" class="video-carousel-next" aria-label="Next article" aria-controls="home-article-list">→</button>
        </div>
        </div>
        <a class="button button-red home-collection-link" href="{{ route('blogs.index') }}">Explore Waihenya Tidbits <span aria-hidden="true">↗</span></a>
      </section>

      <section class="home-editorial home-briefs section-wrap" aria-labelledby="briefs-title">
        <div class="section-label"><span class="label-dash"></span> WATCH &amp; LISTEN</div>
        <div class="home-editorial-heading">
          <h2 id="briefs-title">Waihenya <em>Briefs.</em></h2>
          <p>Ideas, experiences and conversations on the journey towards sustainable justice.</p>
        </div>
        <div class="video-carousel" role="region" aria-roledescription="carousel" aria-label="Waihenya Briefs videos">
        <div class="video-carousel-track" id="home-video-list" tabindex="0" aria-label="Video slides">
        @foreach ($videos as $video)
        <article class="home-video" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}">
          <div class="home-video-player"><x-videos.player :video="$video" /></div>
          <div class="home-video-copy">
            <p class="home-entry-overline">{{ $video->category }}@if ($video->duration_label) &nbsp; · &nbsp; {{ $video->duration_label }}@endif</p>
            <h3>{{ $video->title }}</h3>
            @if ($video->description)
            <p>{{ $video->description }}</p>
            @endif
          </div>
        </article>
        @endforeach
        </div>
        <div class="video-carousel-controls" aria-label="Video navigation">
          <button type="button" class="video-carousel-prev" aria-label="Previous video" aria-controls="home-video-list">←</button>
          <span class="video-carousel-count" aria-live="polite">01 / {{ str_pad($videos->count(), 2, '0', STR_PAD_LEFT) }}</span>
          <button type="button" class="video-carousel-next" aria-label="Next video" aria-controls="home-video-list">→</button>
        </div>
        </div>
        <a class="button button-red home-collection-link" href="{{ route('videos') }}">Explore Waihenya Briefs <span aria-hidden="true">↗</span></a>
      </section>

      <section id="connect" class="closing section-wrap"><div class="closing-top"><div class="section-label"><span class="label-dash"></span> THE CONVERSATION CONTINUES</div><p>For our profession. For our institutions.<br />For our country.</p></div><h2>Let’s build a future<br />we can <em>trust.</em></h2><div class="closing-bottom"><p>Thank you for being part of the journey towards sustainable justice, ethical leadership and public trust.</p><a class="button button-outline" href="#home">Back to the top</a></div></section>
    
</x-layouts.site>
