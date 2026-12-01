<?php

use App\Models\Article;
use App\Models\Asset;
use App\Models\GalleryPhoto;
use App\Models\Video;
use Illuminate\Database\LazyLoadingViolationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('stored assets build their url from the disk', function () {
    Storage::fake('public');
    $asset = Asset::factory()->create(['path' => 'gallery/photo.webp']);

    expect($asset->url)->toBe(Storage::disk('public')->url('gallery/photo.webp'));
});

test('external assets use their external url', function () {
    $asset = Asset::factory()->external('https://cdn.example.com/brief.mp4')->create();

    expect($asset->url)->toBe('https://cdn.example.com/brief.mp4')
        ->and($asset->isStored())->toBeFalse();
});

test('assets without a disk or external url have no url', function () {
    $asset = Asset::factory()->create(['disk' => null, 'path' => null]);

    expect($asset->url)->toBeNull();
});

test('deleting an asset deletes its file', function () {
    Storage::fake('public');
    Storage::disk('public')->put('gallery/photo.webp', 'image');
    $asset = Asset::factory()->create(['path' => 'gallery/photo.webp']);

    $asset->delete();

    Storage::disk('public')->assertMissing('gallery/photo.webp');
});

test('an asset in use cannot be deleted', function (string $usage) {
    $asset = match ($usage) {
        'gallery photo' => GalleryPhoto::factory()->create()->imageAsset,
        'video file' => Video::factory()->create()->videoAsset,
        'video poster' => Video::factory()->withPoster()->create()->posterAsset,
        'article pdf' => Article::factory()->openLetter()->create()->pdfAsset,
    };

    expect(fn () => $asset->delete())->toThrow(QueryException::class);
    $this->assertModelExists($asset);
})->with(['gallery photo', 'video file', 'video poster', 'article pdf']);

test('one asset can be shared by several records', function () {
    $asset = Asset::factory()->image()->create();
    GalleryPhoto::factory()->count(2)->create(['image_asset_id' => $asset->id, 'caption' => 'Shared']);
    Video::factory()->create(['poster_asset_id' => $asset->id]);

    $this->get(route('home'))->assertSuccessful();
    expect(substr_count($this->get(route('home'))->getContent(), $asset->url))->toBe(3);
});

test('gallery alt text falls back to the asset alt', function () {
    $asset = Asset::factory()->image()->create(['alt' => 'Default asset description']);
    GalleryPhoto::factory()->create(['image_asset_id' => $asset->id, 'alt' => null]);

    $this->get(route('home'))->assertSee('alt="Default asset description"', escape: false);
});

test('lazy loading asset relations is prevented outside production', function () {
    GalleryPhoto::factory()->count(2)->create();

    expect(fn () => GalleryPhoto::all()->first()->imageAsset)->toThrow(LazyLoadingViolationException::class);
});

test('replacing an asset file deletes the old file and refreshes metadata', function () {
    Storage::fake('public');
    Storage::disk('public')->put('images/old.png', UploadedFile::fake()->image('old.png', 10, 10)->getContent());
    Storage::disk('public')->put('images/new.png', UploadedFile::fake()->image('new.png', 30, 20)->getContent());
    $asset = Asset::factory()->create(['path' => 'images/old.png']);

    $asset->update(['path' => 'images/new.png']);

    Storage::disk('public')->assertMissing('images/old.png');
    expect($asset->refresh())->width->toBe(30)->height->toBe(20)->mime_type->toBe('image/png');
});

test('external assets guess their type from the url', function () {
    $asset = Asset::factory()->external('https://cdn.example.com/briefs/intro.mp4')->create();

    expect($asset->mime_type)->toBe('video/mp4')->and($asset->isVideo())->toBeTrue();
});

test('new ordered records are added to the end of the list', function () {
    GalleryPhoto::factory()->create(['sort_order' => 5]);

    expect(GalleryPhoto::factory()->create()->sort_order)->toBe(6);
});
