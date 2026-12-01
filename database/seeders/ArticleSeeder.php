<?php

namespace Database\Seeders;

use App\Models\Article;
use Database\Seeders\Concerns\SeedsContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ArticleSeeder extends Seeder
{
    use SeedsContent;

    public function run(): void
    {
        // The source site only dates the open letter. The other articles get
        // placeholder dates one day apart so they keep the site's existing order.
        $latest = Carbon::parse('2026-11-22');

        foreach ($this->seedData('articles') as $position => $data) {
            $article = Article::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'type' => $data['type'],
                    'title' => $data['title'],
                    'subtitle' => $data['subtitle'],
                    'deck' => $data['deck'],
                    'category' => $data['category'],
                    'running_head' => $data['running_head'],
                    'byline' => $data['byline'],
                    'meta_description' => $data['meta_description'],
                    'excerpt' => $data['excerpt'],
                    'feature_overline' => $data['feature_overline'] ?? null,
                    'feature_heading' => $data['feature_heading'] ?? null,
                    'teaser_left' => $data['teaser_left'],
                    'teaser_right' => $data['teaser_right'],
                    'body_pages' => $data['body_pages'],
                    'pdf_asset_id' => $data['pdf'] ? $this->seedAsset($data['pdf'], 'articles')->id : null,
                    'is_featured' => $data['is_featured'],
                    'published_at' => $data['published_at'] ?? $latest->copy()->subDays($position),
                ],
            );

            if ($article->wasRecentlyCreated) {
                $this->seedComments($article, $data['comments']);
            }
        }
    }
}
