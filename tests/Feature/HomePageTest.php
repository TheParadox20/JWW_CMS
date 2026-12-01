<?php

use App\Models\FocusArea;
use App\Models\GalleryPhoto;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the home page renders with no content', function () {
    $this->get(route('home'))->assertSuccessful();
    $this->get(route('blogs.index'))->assertSuccessful()->assertSee('0 articles');
    $this->get(route('videos'))->assertSuccessful()->assertSee('0 videos');
});

test('gallery photos are ordered, numbered and filtered by publish state', function () {
    GalleryPhoto::factory()->create(['sort_order' => 2, 'caption' => 'Second photo']);
    GalleryPhoto::factory()->create(['sort_order' => 1, 'caption' => 'First photo']);
    GalleryPhoto::factory()->unpublished()->create(['caption' => 'Hidden photo']);

    $this->get(route('home'))
        ->assertSeeInOrder(['<span>01</span> First photo', '<span>02</span> Second photo'], escape: false)
        ->assertSee('aria-label="2 of 2"', escape: false)
        ->assertDontSee('Hidden photo');
});

test('focus areas follow their sort order', function () {
    FocusArea::factory()->create(['sort_order' => 2, 'title' => 'Later area']);
    FocusArea::factory()->create(['sort_order' => 1, 'title' => 'Earlier area']);

    $this->get(route('home'))->assertSeeInOrder(['Earlier area', 'Later area']);
});

test('unpublished videos are hidden', function () {
    Video::factory()->create(['title' => 'Visible brief']);
    Video::factory()->unpublished()->create(['title' => 'Hidden brief']);

    $this->get(route('home'))->assertSee('Visible brief')->assertDontSee('Hidden brief');
    $this->get(route('videos'))->assertSee('1 video')->assertDontSee('Hidden brief');
});

test('the privacy page renders', function () {
    $this->get(route('privacy'))->assertSuccessful()->assertSee('Privacy <em>policy.</em>', escape: false);
});
