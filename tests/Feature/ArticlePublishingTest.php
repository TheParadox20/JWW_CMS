<?php

use App\Enums\ArticleType;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Models\Article;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
    $this->travelTo(Carbon::parse('2026-12-02 11:24:00'));
});

test('an article can be created and published in one step', function () {
    $undoRepeaterFake = Repeater::fake();

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'type' => ArticleType::Article->value,
            'title' => 'Published straight away',
            'slug' => 'published-straight-away',
            'subtitle' => 'No date picking needed',
            'category' => 'GOVERNANCE',
            'running_head' => 'WAIHENYA TIDBITS / GOVERNANCE',
            'byline' => 'WAIHENYA TIDBITS',
            'teaser_left' => '<p>Left</p>',
            'teaser_right' => '<p>Right</p>',
            'body_pages' => [['left' => '<p>Body left</p>', 'right' => '<p>Body right</p>']],
            'published_at' => null,
        ])
        ->callAction(TestAction::make('createAndPublish')->schemaComponent('form-actions', schema: 'content'))
        ->assertHasNoFormErrors();

    $undoRepeaterFake();

    $article = Article::sole();
    expect($article->published_at->equalTo(now()))->toBeTrue()
        ->and($article->isPublished())->toBeTrue();
    $this->get(route('blog.show', $article))->assertSuccessful();
});

test('the plain create button keeps an article without a date as a draft', function () {
    $undoRepeaterFake = Repeater::fake();

    Livewire::test(CreateArticle::class)
        ->fillForm(Article::factory()->draft()->make(['slug' => 'still-a-draft'])->only([
            'type', 'title', 'slug', 'subtitle', 'category', 'running_head', 'byline', 'teaser_left', 'teaser_right', 'body_pages',
        ]))
        ->call('create')
        ->assertHasNoFormErrors();

    $undoRepeaterFake();

    expect(Article::firstWhere('slug', 'still-a-draft')->published_at)->toBeNull();
});

test('a draft can be published from the edit page, saving other changes too', function (string $state) {
    $article = $state === 'draft'
        ? Article::factory()->draft()->create()
        : Article::factory()->create(['published_at' => now()->addWeek()]);

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->assertActionVisible('publishNow')
        ->assertActionHidden('unpublish')
        ->fillForm(['subtitle' => 'Edited before publishing'])
        ->callAction('publishNow')
        ->assertHasNoFormErrors()
        ->assertActionHidden('publishNow')
        ->assertActionVisible('unpublish');

    $article->refresh();
    expect($article->published_at->equalTo(now()))->toBeTrue()
        ->and($article->subtitle)->toBe('Edited before publishing');
})->with(['draft', 'scheduled']);

test('a published article can be unpublished back to a draft', function () {
    $article = Article::factory()->create(['published_at' => now()->subDay()]);

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->assertActionHidden('publishNow')
        ->callAction('unpublish')
        ->assertHasNoFormErrors();

    expect($article->refresh()->published_at)->toBeNull();
    $this->get(route('blog.show', $article))->assertNotFound();
});

test('the publish date field can be set to the current time', function () {
    $article = Article::factory()->draft()->create();

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->callAction(TestAction::make('setPublishDateToNow')->schemaComponent('published_at'))
        ->assertFormSet(['published_at' => now()->format('Y-m-d H:i')]);

    expect($article->refresh()->published_at)->toBeNull();
});

test('open letter dates are shown in Nairobi time', function () {
    $letter = Article::factory()->openLetter()->create(['published_at' => Carbon::parse('2026-11-22 00:30:00')]);

    expect(config('app.timezone'))->toBe('Africa/Nairobi');
    $this->get(route('blog.show', $letter))
        ->assertSee('<time datetime="2026-11-22">22 NOVEMBER 2026</time>', escape: false)
        ->assertSee('content="2026-11-22T00:30:00+03:00"', escape: false);
});
