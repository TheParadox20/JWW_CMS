<?php

use App\Models\Article;
use App\Models\Comment;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->article = Article::factory()->create();
    $this->articleForm = 'comment-form-article-'.$this->article->id;
});

test('visitors can post a comment that is visible straight away', function () {
    $response = $this->post(route('blog.comments.store', $this->article), [
        'form' => $this->articleForm,
        'author_name' => '  Wanjiru K. ',
        'body' => ' A thoughtful piece. ',
    ]);

    $comment = Comment::sole();
    $response->assertRedirect(route('blog.show', $this->article).'#comment-'.$comment->id)
        ->assertSessionHas('comment_posted_on', 'article-'.$this->article->id)
        ->assertSessionMissing('comment_author_name');
    expect($comment)
        ->author_name->toBe('Wanjiru K.')
        ->body->toBe('A thoughtful piece.')
        ->is_approved->toBeTrue()
        ->parent_id->toBeNull()
        ->commentable->is($this->article)->toBeTrue();

    $this->get(route('blog.show', $this->article))
        ->assertSee('Thank you. Your comment has been posted.')
        ->assertSee('Comments <span>(1)</span>', escape: false)
        ->assertSee('id="comment-'.$comment->id.'"', escape: false)
        ->assertDontSee('value="Wanjiru K."', escape: false);
});

test('replies attach to the comment being replied to', function () {
    $parent = Comment::factory()->for($this->article, 'commentable')->create();

    $this->post(route('blog.comments.store', $this->article), [
        'form' => "{$this->articleForm}-reply-{$parent->id}",
        'parent_id' => $parent->id,
        'author_name' => 'Otieno',
        'body' => 'Agreed.',
    ])->assertSessionHasNoErrors();

    expect(Comment::latest('id')->first()->parent_id)->toBe($parent->id);
});

test('replying to a reply keeps the thread one level deep', function () {
    $topLevel = Comment::factory()->for($this->article, 'commentable')->create();
    $reply = Comment::factory()->for($this->article, 'commentable')->create(['parent_id' => $topLevel->id]);

    $this->post(route('blog.comments.store', $this->article), [
        'form' => "{$this->articleForm}-reply-{$reply->id}",
        'parent_id' => $reply->id,
        'author_name' => 'Otieno',
        'body' => 'Adding to this.',
    ])->assertSessionHasNoErrors();

    expect(Comment::latest('id')->first()->parent_id)->toBe($topLevel->id);
});

test('visitors can comment on a video and its discussion opens after posting', function () {
    $video = Video::factory()->create();

    $response = $this->post(route('videos.comments.store', $video), [
        'form' => 'comment-form-video-'.$video->id,
        'author_name' => 'Akinyi',
        'body' => 'Great brief.',
    ]);

    $comment = Comment::sole();
    $response->assertRedirect(route('videos').'#comment-'.$comment->id);
    expect($comment->commentable->is($video))->toBeTrue();

    $page = $this->get(route('videos'))
        ->assertSee('Thank you. Your comment has been posted.')
        ->assertSee('aria-expanded="true"', escape: false)
        ->getContent();

    preg_match('/<section class="discussion"[^>]*id="discussion-'.$video->slug.'"[^>]*>/', $page, $discussionTag);
    expect($discussionTag[0])->not->toMatch('/\shidden\b/');
});

test('a name and comment are required', function () {
    $this->from(route('blog.show', $this->article))
        ->post(route('blog.comments.store', $this->article), ['form' => $this->articleForm])
        ->assertRedirect(route('blog.show', $this->article).'#'.$this->articleForm)
        ->assertSessionHasErrors([
            'author_name' => 'The name field is required.',
            'body' => 'The comment field is required.',
        ]);

    expect(Comment::count())->toBe(0);
});

test('names and comments have a maximum length', function (string $field, int $length, string $message) {
    $this->post(route('blog.comments.store', $this->article), [
        'form' => $this->articleForm,
        'author_name' => 'Akinyi',
        'body' => 'Great piece.',
        $field => str_repeat('a', $length),
    ])->assertSessionHasErrors([$field => $message]);
})->with([
    'name' => ['author_name', 81, 'The name field must not be greater than 80 characters.'],
    'comment' => ['body', 2001, 'The comment field must not be greater than 2000 characters.'],
]);

test('replies must belong to a visible comment in the same thread', function (string $parentState) {
    $parent = match ($parentState) {
        'other article' => Comment::factory()->for(Article::factory(), 'commentable')->create(),
        'hidden' => Comment::factory()->for($this->article, 'commentable')->hidden()->create(),
    };

    $this->post(route('blog.comments.store', $this->article), [
        'form' => $this->articleForm,
        'parent_id' => $parent->id,
        'author_name' => 'Akinyi',
        'body' => 'Replying.',
    ])->assertSessionHasErrors(['parent_id' => 'The selected comment you are replying to is invalid.']);

    expect(Comment::count())->toBe(1);
})->with(['other article', 'hidden']);

test('a failed reply reopens its form with the error and the text entered', function () {
    $parent = Comment::factory()->for($this->article, 'commentable')->create();
    $replyForm = "{$this->articleForm}-reply-{$parent->id}";

    $page = $this->from(route('blog.show', $this->article))
        ->followingRedirects()
        ->post(route('blog.comments.store', $this->article), [
            'form' => $replyForm,
            'parent_id' => $parent->id,
            'author_name' => '',
            'body' => 'My unfinished reply',
        ])
        ->assertSee('The name field is required.')
        ->assertSee('My unfinished reply')
        ->getContent();

    expect($page)->toMatch('/<details class="comment-reply"\s+open\s*>/');
});

test('comments cannot be posted on unpublished content', function (string $target) {
    $url = match ($target) {
        'draft article' => route('blog.comments.store', Article::factory()->draft()->create()),
        'unpublished video' => route('videos.comments.store', Video::factory()->unpublished()->create()),
    };

    $this->post($url, ['form' => 'comment-form', 'author_name' => 'Akinyi', 'body' => 'Hello'])
        ->assertNotFound();

    expect(Comment::count())->toBe(0);
})->with(['draft article', 'unpublished video']);

test('comment text is escaped when displayed', function () {
    $this->post(route('blog.comments.store', $this->article), [
        'form' => $this->articleForm,
        'author_name' => '<b>Mallory</b>',
        'body' => '<script>alert(1)</script>',
    ]);

    $this->get(route('blog.show', $this->article))
        ->assertDontSee('<script>alert(1)</script>', escape: false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', escape: false);
});
