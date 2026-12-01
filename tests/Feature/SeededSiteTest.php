<?php

use App\Models\Asset;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\FocusAreaSeeder;
use Database\Seeders\GalleryPhotoSeeder;
use Database\Seeders\VideoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');

    $this->seed([GalleryPhotoSeeder::class, FocusAreaSeeder::class, ArticleSeeder::class, VideoSeeder::class]);
});

test('seeded pages render the original content', function (string $routeName, array $parameters, array $expected) {
    $this->get(route($routeName, $parameters))
        ->assertSuccessful()
        ->assertSeeInOrder($expected, escape: false);
})->with([
    'home' => ['home', [], [
        'Justice that<br /><em>builds</em> trust',
        '<span>01</span> A moment of recognition',
        '<h3>Dispute resolution</h3>',
        '<time datetime="2026-11-22">22 NOVEMBER 2026</time>',
        'The State of the Judiciary Report 2025/26',
        'Continue reading the open letter',
        'Justice people can access',
        'INTRODUCTION &nbsp; · &nbsp; 1 MIN 47 SEC',
    ]],
    'blog listing' => ['blogs.index', [], [
        '5 articles',
        'A welcome first step,<br/><em>not yet a destination.</em>',
        'Read the open letter',
        'Justice people can access',
        'Technology and human judgment',
    ]],
    'videos' => ['videos', [], [
        '2 videos',
        'Campaign introduction',
        'id="discussion-campaign-introduction"',
        'Comments <span>(3)</span>',
        'State of the Judiciary',
    ]],
    'open letter' => ['blog.show', ['state-of-the-judiciary-report-2025-26'], [
        'Read original PDF',
        'aria-label="Open letter page 1"',
        'A Welcome First Step, Not Yet a Destination',
        'aria-label="Open letter page 5"',
        '<span>05</span>',
        'Comments <span>(3)</span>',
        'Return to the blog',
    ]],
    'article' => ['blog.show', ['justice-people-can-access'], [
        'WAIHENYA TIDBITS / ACCESS TO JUSTICE',
        'Justice people can access',
        'Comments <span>(3)</span>',
        '<span class="comment-avatar" aria-hidden="true">AM</span>',
        'Daniel K.',
        'Grace N.',
        'Back to home',
    ]],
]);

test('seeding twice does not duplicate content', function () {
    $this->seed([GalleryPhotoSeeder::class, FocusAreaSeeder::class, ArticleSeeder::class, VideoSeeder::class]);

    $this->assertDatabaseCount('articles', 5);
    $this->assertDatabaseCount('videos', 2);
    $this->assertDatabaseCount('gallery_photos', 18);
    $this->assertDatabaseCount('focus_areas', 3);
    $this->assertDatabaseCount('comments', 21);
    $this->assertDatabaseCount('assets', 22);
});

test('seeded media is copied to the public disk and recorded as assets', function () {
    Storage::disk('public')->assertExists([
        'gallery/journey-recognition.webp',
        'videos/Campaign_Intro.mp4',
        'videos/posters/campaign-intro-poster.jpg',
        'articles/state-of-the-judiciary-open-letter.pdf',
    ]);

    expect(Asset::firstWhere('path', 'gallery/journey-recognition.webp'))
        ->disk->toBe('public')
        ->mime_type->toBe('image/webp')
        ->width->toBe(1400)
        ->height->toBe(787)
        ->and(Asset::firstWhere('path', 'videos/Campaign_Intro.mp4'))
        ->mime_type->toBe('video/mp4')
        ->width->toBeNull();
});
