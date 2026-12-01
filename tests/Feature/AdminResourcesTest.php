<?php

use App\Enums\ArticleType;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Assets\Pages\ManageAssets;
use App\Filament\Resources\Comments\Pages\ManageComments;
use App\Filament\Resources\GalleryPhotos\Pages\ManageGalleryPhotos;
use App\Filament\Resources\Videos\Pages\ManageVideos;
use App\Models\Article;
use App\Models\Asset;
use App\Models\Comment;
use App\Models\GalleryPhoto;
use App\Models\User;
use App\Models\Video;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\FocusAreaSeeder;
use Database\Seeders\GalleryPhotoSeeder;
use Database\Seeders\VideoSeeder;
use Filament\Actions\CreateAction;
use Filament\Actions\Testing\TestAction;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

test('every admin screen renders', function (string $path) {
    Article::factory()->openLetter()->create();
    GalleryPhoto::factory()->create();
    Video::factory()->withPoster()->create();
    Comment::factory()->hidden()->create();

    $this->get($path)->assertSuccessful();
})->with([
    '/admin/articles',
    '/admin/articles/create',
    '/admin/assets',
    '/admin/comments',
    '/admin/focus-areas',
    '/admin/gallery-photos',
    '/admin/videos',
]);

test('every admin screen renders the full seeded site content', function () {
    $this->seed([GalleryPhotoSeeder::class, FocusAreaSeeder::class, ArticleSeeder::class, VideoSeeder::class]);
    $letter = Article::firstWhere('slug', 'state-of-the-judiciary-report-2025-26');

    foreach (['/admin/articles', '/admin/assets', '/admin/comments', '/admin/focus-areas', '/admin/gallery-photos', '/admin/videos', "/admin/articles/{$letter->getRouteKey()}/edit"] as $path) {
        $this->get($path)->assertSuccessful();
    }
});

test('the article edit screen renders', function () {
    $article = Article::factory()->openLetter()->create();

    $this->get("/admin/articles/{$article->getRouteKey()}/edit")->assertSuccessful();
});

test('admins can create an article', function () {
    $undoRepeaterFake = Repeater::fake();

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'type' => ArticleType::Article->value,
            'title' => 'A new perspective',
            'slug' => 'a-new-perspective',
            'subtitle' => 'Thinking about institutions',
            'category' => 'GOVERNANCE',
            'running_head' => 'WAIHENYA TIDBITS / GOVERNANCE',
            'byline' => 'WAIHENYA TIDBITS',
            'teaser_left' => '<p>Teaser left</p>',
            'teaser_right' => '<p>Teaser right</p>',
            'body_pages' => [['left' => '<p>Body left</p>', 'right' => '<p>Body right</p>']],
            'published_at' => now()->subHour(),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $undoRepeaterFake();

    $article = Article::sole();
    expect($article->title)->toBe('A new perspective')
        ->and($article->body_pages)->toHaveCount(1)
        ->and($article->body_pages[0]['left'])->toContain('Body left')
        ->and($article->isPublished())->toBeTrue();

    $this->get(route('blog.show', $article))->assertSee('Body right');
});

test('article slugs must be unique', function () {
    Article::factory()->create(['slug' => 'taken']);
    $undoRepeaterFake = Repeater::fake();

    Livewire::test(CreateArticle::class)
        ->fillForm(['slug' => 'taken'])
        ->call('create')
        ->assertHasFormErrors(['slug' => 'unique']);

    $undoRepeaterFake();
});

test('admins can edit an article', function () {
    $article = Article::factory()->create();

    Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
        ->fillForm(['subtitle' => 'An updated subtitle'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($article->refresh()->subtitle)->toBe('An updated subtitle');
});

test('uploading to the media library records the file and its metadata', function () {
    Livewire::test(ManageAssets::class)
        ->callAction(CreateAction::class, data: [
            'path' => UploadedFile::fake()->image('portrait.jpg', 640, 480),
            'alt' => 'A portrait',
        ])
        ->assertHasNoActionErrors();

    $asset = Asset::sole();
    expect($asset)
        ->disk->toBe('public')
        ->original_name->toBe('portrait.jpg')
        ->mime_type->toBe('image/jpeg')
        ->width->toBe(640)
        ->height->toBe(480)
        ->alt->toBe('A portrait');
    Storage::disk('public')->assertExists($asset->path);
});

test('assets in use cannot be deleted from the library', function () {
    $inUse = GalleryPhoto::factory()->create()->imageAsset;
    $unused = Asset::factory()->create();

    Livewire::test(ManageAssets::class)
        ->assertActionDisabled(TestAction::make('delete')->table($inUse))
        ->assertActionEnabled(TestAction::make('delete')->table($unused));
});

test('a new gallery photo can be added with an existing asset', function () {
    $asset = Asset::factory()->image()->create();
    GalleryPhoto::factory()->create();

    Livewire::test(ManageGalleryPhotos::class)
        ->callAction(CreateAction::class, data: [
            'image_asset_id' => $asset->id,
            'caption' => 'A new moment',
            'is_published' => true,
        ])
        ->assertHasNoActionErrors();

    expect(GalleryPhoto::firstWhere('caption', 'A new moment'))
        ->image_asset_id->toBe($asset->id)
        ->sort_order->toBe(2);
});

test('a video can be created with a new poster uploaded inline', function () {
    $file = Asset::factory()->video()->create();

    Livewire::test(ManageVideos::class)
        ->mountAction(CreateAction::class)
        ->callAction(
            TestAction::make('createOption')->schemaComponent('poster_asset_id', schema: 'mountedActionSchema0'),
            data: ['path' => UploadedFile::fake()->image('poster.png', 1280, 720)],
        )
        ->assertHasNoActionErrors();

    $poster = Asset::firstWhere('original_name', 'poster.png');
    expect($poster)->not->toBeNull()
        ->and($poster->disk)->toBe('public')
        ->and($poster->width)->toBe(1280);
});

test('hidden comments can be shown again and visible ones hidden', function () {
    $comment = Comment::factory()->hidden()->create();

    Livewire::test(ManageComments::class)
        ->callAction(TestAction::make('show')->table($comment));
    expect($comment->refresh()->is_approved)->toBeTrue();

    Livewire::test(ManageComments::class)
        ->callAction(TestAction::make('hide')->table($comment));
    expect($comment->refresh()->is_approved)->toBeFalse();
});

test('comments cannot be created from the admin', function () {
    Livewire::test(ManageComments::class)->assertActionDoesNotExist(CreateAction::class);
});
