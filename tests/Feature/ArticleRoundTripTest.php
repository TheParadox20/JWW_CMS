<?php

use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Models\Article;
use App\Models\User;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('saving a seeded article in the admin keeps its content and formatting', function () {
    Storage::fake('public');
    $this->seed(ArticleSeeder::class);
    $this->actingAs(User::factory()->create());
    $letter = Article::firstWhere('slug', 'state-of-the-judiciary-report-2025-26');
    $before = $letter->body_pages;

    Livewire::test(EditArticle::class, ['record' => $letter->getRouteKey()])
        ->call('save')
        ->assertHasNoFormErrors();

    $after = $letter->refresh()->body_pages;
    $tags = fn (string $html): array => array_count_values(array_map('strtolower', preg_match_all('/<(p|strong|h2|h3|h4|em)\b/i', $html, $m) ? $m[1] : []));
    $text = fn (string $html): string => preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html)));

    expect($after)->toHaveCount(count($before));
    foreach ($before as $index => $page) {
        foreach (['left', 'right'] as $column) {
            expect($text($after[$index][$column]))->toBe($text($page[$column]))
                ->and($tags($after[$index][$column]))->toBe($tags($page[$column]));
        }
    }
});
