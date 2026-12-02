<?php

use App\Models\Article;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('pages without their own preview use the site defaults', function () {
    $this->get(route('home'))
        ->assertSee('<meta property="og:type" content="website" />', escape: false)
        ->assertSee('<meta property="og:url" content="'.route('home').'" />', escape: false)
        ->assertSee('<meta property="og:title" content="Jacqueline Wanjiku Waihenya | Advancing Sustainable Justice" />', escape: false)
        ->assertSee('<meta property="og:image" content="'.asset('assets/og-image.jpg').'" />', escape: false)
        ->assertSee('<meta property="og:image:type" content="image/jpeg" />', escape: false)
        ->assertSee('<meta property="og:image:width" content="1200" />', escape: false)
        ->assertSee('<meta property="og:image:height" content="630" />', escape: false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image" />', escape: false);
});

test('article pages describe the article to link previews', function () {
    $article = Article::factory()->create([
        'title' => 'Leadership that earns trust',
        'subtitle' => 'Accountability as a daily practice',
        'meta_description' => null,
        'published_at' => '2026-11-20 09:00:00',
    ]);

    $this->get(route('blog.show', $article))
        ->assertSee('<link rel="canonical" href="'.route('blog.show', $article).'" />', escape: false)
        ->assertSee('<meta property="og:type" content="article" />', escape: false)
        ->assertSee('<meta property="og:title" content="Leadership that earns trust" />', escape: false)
        ->assertSee('<meta property="og:description" content="Accountability as a daily practice" />', escape: false)
        ->assertSee('<meta property="article:published_time" content="2026-11-20T09:00:00+03:00" />', escape: false)
        ->assertSee('data-share-url="'.route('blog.show', $article).'"', escape: false)
        ->assertSee('data-share-title="Leadership that earns trust"', escape: false);
});

test('each video has a shareable page that previews that video', function () {
    $other = Video::factory()->create(['title' => 'Another brief']);
    $video = Video::factory()->withPoster()->create([
        'title' => 'Campaign introduction',
        'description' => 'Get to know Jacqueline.',
    ]);

    $page = $this->get(route('videos.show', $video))
        ->assertSuccessful()
        ->assertSee('<title>Campaign introduction | Waihenya Briefs</title>', escape: false)
        ->assertSee('<meta property="og:type" content="video.other" />', escape: false)
        ->assertSee('<meta property="og:url" content="'.route('videos.show', $video).'" />', escape: false)
        ->assertSee('<meta property="og:description" content="Get to know Jacqueline." />', escape: false)
        ->assertSee('<meta property="og:image" content="'.$video->posterAsset->url.'" />', escape: false)
        ->assertSee('<meta property="og:image:type" content="image/webp" />', escape: false)
        ->assertSee('<meta property="og:image:width" content="1400" />', escape: false)
        ->assertSee('<meta property="og:image:height" content="933" />', escape: false)
        ->assertSee('Another brief')
        ->getContent();

    $cardTag = fn (Video $card): string => preg_match('/<article class="brief-card" id="video-'.$card->slug.'"[^>]*>/', $page, $match) ? $match[0] : '';
    expect($cardTag($video))->toContain('data-scroll-into-view')
        ->and($cardTag($other))->not->toContain('data-scroll-into-view');
});

test('videos without a poster share the default image', function () {
    $video = Video::factory()->create();

    $this->get(route('videos.show', $video))
        ->assertSee('<meta property="og:image" content="'.asset('assets/og-image.jpg').'" />', escape: false);
});

test('video share buttons link to each video page', function () {
    $video = Video::factory()->create();

    $this->get(route('videos'))
        ->assertSee('data-share-url="'.route('videos.show', $video).'"', escape: false)
        ->assertSee('<meta property="og:url" content="'.route('videos').'" />', escape: false);
});

test('unpublished or unknown videos have no share page', function () {
    $this->get(route('videos.show', Video::factory()->unpublished()->create()))->assertNotFound();
    $this->get('/videos/does-not-exist')->assertNotFound();
});
