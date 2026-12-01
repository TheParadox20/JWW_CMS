<?php

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('draft and scheduled articles are hidden', function (string $state) {
    $article = $state === 'draft'
        ? Article::factory()->draft()->create()
        : Article::factory()->create(['published_at' => now()->addDay()]);

    $this->get(route('blog.show', $article))->assertNotFound();
    $this->get(route('blogs.index'))->assertDontSee($article->title);
    $this->get(route('home'))->assertDontSee($article->title);
})->with(['draft', 'scheduled']);

test('unknown articles return 404', function () {
    $this->get('/blog/does-not-exist')->assertNotFound();
});

test('the featured article leads the blog listing', function () {
    $newer = Article::factory()->create(['published_at' => now()->subDay()]);
    $featured = Article::factory()->featured()->create([
        'published_at' => now()->subWeek(),
        'feature_heading' => 'Featured <em>heading</em>',
    ]);

    $this->get(route('blogs.index'))
        ->assertSuccessful()
        ->assertSeeInOrder(['Featured <em>heading</em>', $newer->title], escape: false)
        ->assertSee('2 articles');
});

test('the newest article is featured when none is flagged', function () {
    Article::factory()->create(['published_at' => now()->subWeek(), 'title' => 'Older piece']);
    Article::factory()->create(['published_at' => now()->subDay(), 'title' => 'Newest piece']);

    $this->get(route('blogs.index'))
        ->assertSeeInOrder(['class="feature-article"', 'Newest piece', 'class="journal-more"', 'Older piece'], escape: false);
});

test('only approved comments are shown and counted', function () {
    $article = Article::factory()->create();
    $approved = Comment::factory()->for($article, 'commentable')->create(['author_name' => 'Amina M.']);
    Comment::factory()->for($article, 'commentable')->create(['parent_id' => $approved->id, 'author_name' => 'Daniel K.']);
    Comment::factory()->for($article, 'commentable')->pending()->create(['author_name' => 'Pending P.']);

    $this->get(route('blog.show', $article))
        ->assertSee('Comments <span>(2)</span>', escape: false)
        ->assertSeeInOrder(['Amina M.', 'comment-replies', 'Daniel K.'], escape: false)
        ->assertDontSee('Pending P.');
});

test('open letters show their date, page numbers and PDF link', function () {
    $letter = Article::factory()->openLetter()->create([
        'published_at' => '2026-11-22 09:00:00',
        'body_pages' => [
            ['left' => '<p>First left</p>', 'right' => '<p>First right</p>'],
            ['left' => '<p>Second left</p>', 'right' => '<p>Second right</p>'],
        ],
    ]);

    $this->get(route('blog.show', $letter))
        ->assertSeeInOrder([
            'Read original PDF',
            '22 NOVEMBER 2026',
            '<p>First left</p>',
            '<span>01</span>',
            'aria-label="Open letter page 2"',
            '<p>Second right</p>',
            '<span>02</span>',
        ], escape: false)
        ->assertSee("{$letter->title} | Jacqueline Wanjiku Waihenya");
});

test('the blog link is marked current on article pages', function () {
    $article = Article::factory()->create();

    $this->get(route('blog.show', $article))
        ->assertSee('aria-current="page">Blog</a>', escape: false)
        ->assertDontSee('aria-current="page">Videos</a>', escape: false);
});
